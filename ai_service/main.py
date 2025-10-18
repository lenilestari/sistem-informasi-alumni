import os
import io
from typing import Optional
from fastapi import FastAPI, UploadFile, File, Form
from fastapi.middleware.cors import CORSMiddleware
from pydantic import BaseModel

# Lazy imports to keep startup fast
whisper_model = None
nlp = None

app = FastAPI(title="AI Tutor Service")

app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"]
    ,allow_headers=["*"]
)

class ExplainRequest(BaseModel):
    text: str
    src_lang: Optional[str] = None  # 'en' or 'id'

def load_whisper():
    global whisper_model
    if whisper_model is None:
        import whisper
        # small/base for CPU; change as needed
        whisper_model = whisper.load_model("base")
    return whisper_model

def load_spacy():
    global nlp
    if nlp is None:
        import spacy
        try:
            nlp = spacy.load("en_core_web_sm")
        except OSError:
            # Model not installed; try to download
            from spacy.cli import download
            download("en_core_web_sm")
            nlp = spacy.load("en_core_web_sm")
    return nlp

def spacy_grammar(text: str):
    try:
        nlp_inst = load_spacy()
        doc = nlp_inst(text)
        tokens = [
            {
                "text": t.text,
                "lemma": t.lemma_,
                "pos": t.pos_,
                "tag": t.tag_,
                "dep": t.dep_,
                "head": t.head.text,
            }
            for t in doc
        ]
        # naive tense heuristic
        tense = "present simple"
        if any(t.tag_ == "VBD" for t in doc):
            tense = "past simple"
        elif any(t.tag_ == "VBG" for t in doc):
            tense = "present continuous"
        # main verb guess
        main_verb = next((t.text for t in doc if t.pos_ == "VERB"), "")
        return {"tokens": tokens, "tense": tense, "mainVerb": main_verb}
    except Exception as e:
        return {"error": str(e)}

def gemini_client():
    import google.generativeai as genai
    key = os.getenv("GEMINI_API_KEY")
    if not key:
        raise RuntimeError("GEMINI_API_KEY not set")
    genai.configure(api_key=key)
    return genai.GenerativeModel("gemini-1.5-flash")

def gemini_translate_and_explain(text: str, src_lang: Optional[str]=None):
    prompt = (
        "You are a bilingual English-Indonesian tutor. Given an input sentence, return a JSON with keys: "
        "translation_en, translation_id, explanation (short grammar explanation), examples (array of 3 simple example sentences in English).\n"
        f"Input: {text}\n"
        + (f"Source language hint: {src_lang}\n" if src_lang else "")
        + "Respond in JSON only."
    )
    model = gemini_client()
    resp = model.generate_content(prompt)
    # Extract JSON block
    import json, re
    m = re.search(r"\{[\s\S]*\}", resp.text)
    if not m:
        return {"translation_en": "", "translation_id": "", "explanation": resp.text, "examples": []}
    try:
        data = json.loads(m.group(0))
    except Exception:
        data = {"translation_en": "", "translation_id": "", "explanation": resp.text, "examples": []}
    return data

@app.post("/stt")
async def stt(file: UploadFile = File(...)):
    # Expect audio file (wav/webm/m4a)
    try:
        model = load_whisper()
        audio_bytes = await file.read()
        with open("/tmp/input_audio", "wb") as f:
            f.write(audio_bytes)
        result = model.transcribe("/tmp/input_audio")
        return {"text": result.get("text", "").strip(), "language": result.get("language", "")}
    except Exception as e:
        return {"error": str(e)}

@app.post("/grammar")
async def grammar(req: ExplainRequest):
    return spacy_grammar(req.text)

@app.post("/explain")
async def explain(req: ExplainRequest):
    data = gemini_translate_and_explain(req.text, req.src_lang)
    gram = spacy_grammar(data.get("translation_en") or req.text)
    return {"input": req.text, "src_lang": req.src_lang, "translation": data, "grammar": gram}

@app.post("/s2t")
async def s2t(file: UploadFile = File(...), target_lang: Optional[str] = Form("en")):
    # STT -> translate+explain+grammar
    stt_res = await stt(file)
    text = stt_res.get("text", "") if isinstance(stt_res, dict) else ""
    src_lang = stt_res.get("language", "") if isinstance(stt_res, dict) else None
    exp = await explain(ExplainRequest(text=text, src_lang=src_lang))
    return {"stt": stt_res, "analysis": exp}

@app.get("/")
async def root():
    return {"ok": True, "service": "AI Tutor Service"}

