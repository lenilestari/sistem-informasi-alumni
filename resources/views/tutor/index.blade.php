<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">AI Tutor</h2>
        <p class="text-sm text-gray-500">Speak a phrase (EN/ID). The app transcribes, translates to English if needed, analyzes grammar & vocabulary, shows examples, and can speak the English result.</p>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-lg shadow p-4">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="font-semibold">Camera & Mic</h3>
                    <span class="inline-flex items-center text-xs rounded-full px-2 py-0.5 bg-blue-50 text-blue-700">MVP</span>
                </div>
                <div class="relative">
                    <video id="tutorVideo" class="w-full rounded bg-black aspect-video" autoplay playsinline muted></video>
                    <div id="overlayText" class="absolute bottom-2 left-2 right-2 text-white text-sm bg-black/60 rounded px-3 py-2"></div>
                </div>
                <div class="mt-4 flex items-center gap-3 flex-wrap">
                    <button id="btnStart" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Start Listening</button>
                    <button id="btnStop" class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300">Stop</button>
                    <label class="text-sm text-gray-700 inline-flex items-center gap-2">
                        Recognize Language:
                        <select id="langSelect" class="border rounded px-2 py-1 text-sm">
                            <option value="en-US" selected>English</option>
                            <option value="id-ID">Indonesian</option>
                        </select>
                    </label>
                    <button id="btnSpeak" class="px-3 py-2 bg-emerald-600 text-white rounded hover:bg-emerald-700" title="Play English result">Play English</button>
                    <button id="btnAIListen" class="px-3 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700" title="Whisper + Gemini + spaCy pipeline">AI Listen</button>
                    <button id="btnAIStop" class="px-3 py-2 bg-indigo-100 text-indigo-800 rounded hover:bg-indigo-200" title="Stop AI recording">Stop AI</button>
                    <button id="btnSave" class="px-3 py-2 bg-purple-600 text-white rounded hover:bg-purple-700" title="Save practice">Save Practice</button>
                    <button id="btnExplain" class="px-3 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700" title="Explain with AI (Gemini)">Explain (AI)</button>
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs bg-gray-100 text-gray-700">
                        <span id="dot" class="inline-block w-1.5 h-1.5 rounded-full bg-gray-400"></span>
                        <span id="statusText" class="font-medium">Idle</span>
                    </span>
                </div>
                <p id="supportWarn" class="mt-2 text-sm text-red-600 hidden">Your browser doesn't support Web Speech API. Try Chrome or use the text box fallback below.</p>
                <div class="mt-3 space-y-2">
                    <div>
                        <div class="text-xs text-gray-500 mb-1">Quick search (from DB)</div>
                        <div class="flex gap-2">
                            <input id="searchInput" class="flex-1 border rounded px-3 py-2" placeholder="Search verbs/phrases (EN or ID)" />
                            <button id="btnSearch" class="px-3 py-2 bg-gray-800 text-white rounded">Search</button>
                        </div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500 mb-1">Suggested:</div>
                        <div class="flex flex-wrap gap-2" id="samples"></div>
                    </div>
                </div>
                <div id="fallbackBox" class="mt-3 hidden">
                    <label class="text-sm text-gray-700">Fallback (no mic):</label>
                    <div class="flex gap-2 mt-1">
                        <input id="fallbackInput" class="flex-1 border rounded px-3 py-2" placeholder="Type here (EN or ID)" />
                        <button id="btnAnalyzeText" class="px-3 py-2 bg-gray-800 text-white rounded">Analyze</button>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Tip: e.g., "Aku suka kamu" or "I love you"</p>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-4">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="font-semibold">Analysis</h3>
                    <span class="text-xs text-gray-500">Grammar & vocabulary</span>
                </div>
                <div class="space-y-3">
                    <div>
                        <div class="text-xs text-gray-500">Transcript</div>
                        <div id="transcript" class="font-medium text-gray-900">-</div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500">English (translated if needed)</div>
                        <div id="englishText" class="text-gray-900">-</div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500">Indonesian (meaning)</div>
                        <div id="indoText" class="text-gray-900">-</div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500">Grammar</div>
                        <div id="grammar" class="text-gray-800">-</div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500">Vocabulary</div>
                        <div id="vocab" class="text-gray-800">-</div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-500">Examples</div>
                        <ul id="examples" class="list-disc list-inside text-gray-800"></ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://unpkg.com/compromise@14.12.0/builds/compromise.min.js"></script>
        <script>
            const video = document.getElementById('tutorVideo');
            const overlay = document.getElementById('overlayText');
            const transcriptEl = document.getElementById('transcript');
            const englishEl = document.getElementById('englishText');
            const grammarEl = document.getElementById('grammar');
            const vocabEl = document.getElementById('vocab');
            const examplesEl = document.getElementById('examples');
            const supportWarn = document.getElementById('supportWarn');
            const langSelect = document.getElementById('langSelect');
            const statusText = document.getElementById('statusText');
            const dot = document.getElementById('dot');
            const samples = document.getElementById('samples');
            const searchInput = document.getElementById('searchInput');
            const btnSearch = document.getElementById('btnSearch');
            let tutorEntries = [];
            const btnExplain = document.getElementById('btnExplain');
            const btnSpeak = document.getElementById('btnSpeak');
            const btnAIListen = document.getElementById('btnAIListen');
            const btnAIStop = document.getElementById('btnAIStop');
            const indoEl = document.getElementById('indoText');
            const fallbackBox = document.getElementById('fallbackBox');
            const fallbackInput = document.getElementById('fallbackInput');
            const btnAnalyzeText = document.getElementById('btnAnalyzeText');

            // Start camera
            (async () => {
                try {
                    const stream = await navigator.mediaDevices.getUserMedia({ video: true, audio: false });
                    video.srcObject = stream;
                } catch (e) {
                    overlay.textContent = 'Camera access blocked. Allow camera to see preview.';
                }
            })();

            // Speech Recognition (Web Speech API)
            const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
            let recognition;
            if (!SpeechRecognition) {
                supportWarn.classList.remove('hidden');
                fallbackBox.classList.remove('hidden');
            } else {
                recognition = new SpeechRecognition();
                recognition.lang = langSelect.value;
                recognition.interimResults = true;
                recognition.maxAlternatives = 1;

                recognition.onstart = () => {
                    dot?.classList.remove('bg-gray-400');
                    dot?.classList.add('bg-green-500');
                    statusText.textContent = 'Listening';
                };

                recognition.onresult = (event) => {
                    let interim = '';
                    let finalText = '';
                    for (let i = event.resultIndex; i < event.results.length; i++) {
                        const res = event.results[i];
                        if (res.isFinal) finalText += res[0].transcript;
                        else interim += res[0].transcript;
                    }
                    const text = (finalText || interim || '').trim();
                    overlay.textContent = text;
                    if (finalText.trim()) handleUtterance(finalText.trim());
                };

                recognition.onerror = (e) => {
                    overlay.textContent = 'Speech error: ' + (e.error || 'unknown');
                    statusText.textContent = 'Error';
                    dot?.classList.remove('bg-green-500');
                    dot?.classList.add('bg-red-500');
                };

                recognition.onend = () => {
                    // Auto-restart while Start is active
                    if (listening) recognition.start();
                    else {
                        statusText.textContent = 'Stopped';
                        dot?.classList.remove('bg-green-500','bg-red-500');
                        dot?.classList.add('bg-gray-400');
                    }
                };
            }

            let listening = false;
            document.getElementById('btnStart').addEventListener('click', async () => {
                if (!recognition) return;
                listening = true;
                overlay.textContent = 'Listening... Speak now';
                statusText.textContent = 'Listening';
                recognition.lang = langSelect.value;
                try {
                    await navigator.mediaDevices.getUserMedia({ audio: true });
                    recognition.start();
                } catch (e) {
                    statusText.textContent = 'Mic permission denied';
                    overlay.textContent = 'Mic permission denied. Allow microphone and try again.';
                    listening = false;
                }
            });
            document.getElementById('btnStop').addEventListener('click', () => {
                listening = false;
                if (recognition) recognition.stop();
                overlay.textContent = '';
                statusText.textContent = 'Stopped';
                dot?.classList.remove('bg-green-500','bg-red-500');
                dot?.classList.add('bg-gray-400');
            });

            function handleUtterance(text) {
                transcriptEl.textContent = text;
                let english = text;
                // If Indonesian recognition, translate to English using simple rules
                if ((langSelect.value || '').toLowerCase() === 'id-id') {
                    english = translateIdToEn(text) || translateUsingDB('id', text) || text;
                }
                englishEl.textContent = english;
                // Show Indonesian meaning for EN input
                const indo = ((langSelect.value || '').toLowerCase() === 'en-us') ? (translateEnToId(english) || translateUsingDB('en', english) || '-') : text;
                if (indoEl) indoEl.textContent = indo;
                analyze(english);
            }

            // Very simple heuristic translator for common Indonesian patterns
            function translateIdToEn(text) {
                const lower = text.toLowerCase().normalize('NFKD');
                // Quick dictionary
                const dict = {
                    'aku':'i','saya':'i','gua':'i','kamu':'you','anda':'you','dia':'he','dia perempuan':'she','kita':'we','kami':'we','mereka':'they',
                    'suka':'love','cinta':'love','sayang':'love','makan':'eat','minum':'drink','pergi':'go','lari':'run','berlari':'run','dengar':'hear','lihat':'see',
                    'musik':'music','pizza':'pizza','kamu':'you','kamu.':'you','kamu!':'you','saya.':'i'
                };
                // Tokenize naive
                const tokens = lower.replace(/[^a-zA-Z\s]/g,'').split(/\s+/).filter(Boolean);
                // Basic subject-verb-object mapping
                let subj = 'i';
                let verb = '';
                const objects = [];
                tokens.forEach(w => {
                    const eng = dict[w] || w;
                    if (['aku','saya','gua','kita','kami','mereka','dia','anda','kamu'].includes(w)) {
                        subj = dict[w] || subj;
                    } else if (['suka','cinta','sayang','makan','minum','pergi','lari','berlari','dengar','lihat'].includes(w) && !verb) {
                        verb = dict[w] || w;
                    } else {
                        objects.push(dict[w] || w);
                    }
                });
                if (!verb) {
                    // handle common phrase "aku suka kamu"
                    if (tokens.join(' ') === 'aku suka kamu' || tokens.join(' ') === 'saya suka kamu') {
                        return 'I love you';
                    }
                    return text; // fallback
                }
                const obj = objects.join(' ').trim();
                let sentence = `${capitalize(subj)} ${verb}${obj? ' ' + obj : ''}`;
                return sentence;
            }

            function capitalize(s){ return s ? s.charAt(0).toUpperCase()+s.slice(1) : s; }

            function translateEnToId(text) {
                const raw = (text || '').trim();
                const lower = raw.toLowerCase();

                // Common phrase overrides (exact, punctuation-insensitive)
                const phraseMap = {
                    'can you repeat that': 'Bisakah kamu mengulanginya?',
                    'can you repeat it': 'Bisakah kamu mengulanginya?',
                    'please repeat that': 'Tolong ulangi itu',
                    'repeat that please': 'Tolong ulangi itu',
                };
                const cleaned = lower.replace(/[!?.,]+$/,'');
                if (phraseMap[cleaned]) return phraseMap[cleaned];

                // Basic bilingual dictionary
                const dict = {
                    'i':'saya','you':'kamu','he':'dia','she':'dia','we':'kami','they':'mereka','me':'saya','it':'itu','that':'itu','this':'ini',
                    'please':'tolong','can':'',
                    'repeat':'ulangi','again':'lagi','say':'katakan','speak':'bicara','help':'bantu',
                    'love':'cinta','like':'suka','eat':'makan','drink':'minum','go':'pergi','run':'lari','see':'lihat','hear':'dengar',
                    'pizza':'pizza','music':'musik'
                };

                // Pattern: "can you <verb phrase>"
                const m = cleaned.match(/^can you\s+(.+)$/);
                if (m) {
                    let rest = m[1].replace(/[!?.,]+$/,'').trim();
                    if (/^repeat( it| that)?$/.test(rest)) return 'Bisakah kamu mengulanginya?';
                    const mapped = rest.split(/\s+/).map(w => (dict[w] ?? w)).join(' ').replace(/\s+/g,' ').trim();
                    const sent = `Bisakah kamu ${mapped}`.trim();
                    return sent.charAt(0).toUpperCase() + sent.slice(1);
                }

                // Token-to-token fallback
                const tokens = cleaned.replace(/[^a-zA-Z\s]/g,'').split(/\s+/).filter(Boolean);
                const mapped = tokens.map(w => (dict[w] ?? w)).filter(Boolean);
                let sentence = mapped.join(' ').replace(/\s+/g,' ').trim();
                return sentence ? sentence.charAt(0).toUpperCase() + sentence.slice(1) : text;
            }

            // DB-backed helpers
            function translateUsingDB(from, text) {
                if (!tutorEntries.length) return '';
                const t = text.trim().toLowerCase();
                if (from === 'id') {
                    // exact phrase match
                    let hit = tutorEntries.find(e => (e.text_id || '').toLowerCase() === t && e.type === 'phrase');
                    if (hit) return hit.text_en;
                    // single word verb match
                    if (!t.includes(' ')) {
                        hit = tutorEntries.find(e => e.type==='verb' && (e.text_id || '').toLowerCase().split('/')[0] === t);
                        if (hit) return hit.text_en;
                    }
                } else {
                    // exact phrase match
                    let hit = tutorEntries.find(e => (e.text_en || '').toLowerCase() === t && e.type === 'phrase');
                    if (hit) return hit.text_id;
                    // single word verb match
                    if (!t.includes(' ')) {
                        hit = tutorEntries.find(e => e.type==='verb' && (e.text_en || '').toLowerCase() === t);
                        if (hit) return hit.text_id;
                    }
                }
                return '';
            }

            function enrichGrammarWithDB(englishText, grammarDesc) {
                if (!tutorEntries.length) return;
                const lower = englishText.toLowerCase();
                const phrase = tutorEntries.find(e => e.type==='phrase' && (e.text_en||'').toLowerCase() === lower);
                if (phrase && phrase.note) grammarDesc.push(`note: ${phrase.note}`);
                const words = lower.split(/\s+/);
                for (const w of words) {
                    const v = tutorEntries.find(e => e.type==='verb' && (e.text_en||'').toLowerCase() === w);
                    if (v && v.note) { grammarDesc.push(`verb note: ${v.note}`); break; }
                }
            }

            function analyze(text) {
                const nlp = window.nlp || (window.compromise ? window.compromise : null);
                let grammarDesc = [];
                let vocabDesc = [];
                let examples = [];

                let pronouns = [];
                let verbs = [];

                if (nlp) {
                    try {
                        const doc = nlp(text);
                        const terms = doc.terms().out('terms');
                        terms.forEach(t => {
                            const tags = t.tags || [];
                            const w = (t.normal || t.text || '').trim();
                            if (!w) return;
                            if (tags.includes('Pronoun')) pronouns.push(w);
                            if (tags.includes('Verb')) verbs.push(w);
                        });
                    } catch(_) { /* ignore */ }
                }
                if (!pronouns.length && !verbs.length) {
                    // fallback heuristic
                    const tokens = text.toLowerCase().replace(/[^a-z\s]/g,'').split(/\s+/).filter(Boolean);
                    const prSet = new Set(['i','you','he','she','we','they','it']);
                    const vbSet = new Set(['love','like','have','do','be','eat','drink','go','run','see','hear','play','want','need']);
                    tokens.forEach(w => {
                        if (prSet.has(w)) pronouns.push(w);
                        if (vbSet.has(w)) verbs.push(w);
                        if (/\w+ed$/.test(w)) verbs.push(w.replace(/ed$/,''));
                    });
                }

                if (verbs.length) grammarDesc.push(`${verbs[0]} = verb (base form)`);

                const lower = text.toLowerCase();
                let tense = 'present simple';
                if (/\b(am|is|are)\b\s+\w+ing\b/.test(lower)) tense = 'present continuous';
                else if (/\b(did|was|were)\b/.test(lower) || /\w+ed\b/.test(lower)) tense = 'past simple';
                grammarDesc.push(`tense = ${tense}`);
                enrichGrammarWithDB(text, grammarDesc);

                if (pronouns.length) vocabDesc.push(`Pronouns: ${Array.from(new Set(pronouns)).join(', ')}`);
                if (verbs.length) vocabDesc.push(`Verbs: ${Array.from(new Set(verbs)).join(', ')}`);
                if (!vocabDesc.length) vocabDesc.push('No key vocabulary detected');

                if (verbs.length) {
                    const v = verbs[0];
                    examples = [`I ${v} pizza`, `I ${v} music`];
                } else {
                    examples = ['I love pizza', 'I love music'];
                }

                grammarEl.textContent = grammarDesc.join(' | ');
                vocabEl.textContent = vocabDesc.join(' | ');
                examplesEl.innerHTML = '';
                examples.forEach(ex => { const li=document.createElement('li'); li.textContent=ex; examplesEl.appendChild(li); });
            }

            // TTS button
            function speak(text) {
                if (!('speechSynthesis' in window)) {
                    overlay.textContent = 'TTS not supported in this browser.';
                    return;
                }
                window.speechSynthesis.cancel();
                const u = new SpeechSynthesisUtterance(text);
                u.lang = 'en-US';
                u.rate = 1.0;
                u.pitch = 1.0;
                const voices = speechSynthesis.getVoices();
                const en = voices.find(v => (v.lang||'').toLowerCase().startsWith('en'));
                if (en) u.voice = en;
                speechSynthesis.speak(u);
            }

            btnSpeak?.addEventListener('click', () => {
                const text = (englishEl.textContent || '').trim();
                if (!text || text === '-') {
                    overlay.textContent = 'Nothing to speak. Say something first.';
                    return;
                }
                speak(text);
            });

            // Explain (AI) via Laravel proxy -> FastAPI (Gemini + spaCy)
            btnExplain?.addEventListener('click', async () => {
                const sourceLang = (langSelect.value||'').toLowerCase().startsWith('id') ? 'id' : 'en';
                const baseText = sourceLang==='en' ? (englishEl.textContent||'').trim() : (transcriptEl.textContent||'').trim();
                const text = baseText || (fallbackInput?.value||'').trim();
                if (!text) { overlay.textContent = 'Nothing to explain.'; return; }
                overlay.textContent = 'Contacting AI...';
                try{
                    const res = await fetch('{{ route('tutor.ai.explain') }}', {
                        method:'POST', headers:{'Content-Type':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content},
                        body: JSON.stringify({ text, src_lang: sourceLang })
                    });
                    const data = await res.json();
                    if (!res.ok) { overlay.textContent = data.error||'AI error'; return; }
                    // Fill panel with AI results
                    const trEn = data.translation?.translation_en || '';
                    const trId = data.translation?.translation_id || '';
                    const expl = data.translation?.explanation || '';
                    const exs = data.translation?.examples || [];
                    transcriptEl.textContent = text;
                    englishEl.textContent = trEn || text;
                    if (indoEl) indoEl.textContent = trId || '-';
                    const gramTense = data.grammar?.tense ? `tense = ${data.grammar.tense}` : '';
                    const mainV = data.grammar?.mainVerb ? `${data.grammar.mainVerb} = verb (base form)` : '';
                    grammarEl.textContent = [mainV, gramTense, expl ? `note: ${expl}` : ''].filter(Boolean).join(' | ');
                    vocabEl.textContent = (data.grammar?.tokens||[]).filter(t=>t.pos==='PRON' || t.pos==='VERB').map(t=>`${t.text}/${t.pos}`).join(', ') || '-';
                    examplesEl.innerHTML = '';
                    (exs||[]).forEach(ex=>{ const li=document.createElement('li'); li.textContent=ex; examplesEl.appendChild(li); });
                    overlay.textContent = 'AI ready.';
                }catch(e){ overlay.textContent = 'AI service unavailable.'; }
            });

            // Save Practice to DB
            document.getElementById('btnSave')?.addEventListener('click', async () => {
                const transcript = (transcriptEl.textContent||'').trim();
                const english = (englishEl.textContent||'').trim();
                const indo = (indoEl?.textContent||'').trim();
                const grammar = (grammarEl.textContent||'').trim();
                const vocabulary = (vocabEl.textContent||'').trim();
                const examples = Array.from(examplesEl.querySelectorAll('li')).map(li => li.textContent);
                try{
                    const res = await fetch('{{ route('tutor.history.store') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({ transcript, english_text: english, indo_text: indo, grammar, vocabulary, examples: JSON.stringify(examples) })
                    });
                    if(res.ok){ overlay.textContent = 'Saved to history.'; }
                    else { overlay.textContent = 'Failed to save.'; }
                }catch(_){ overlay.textContent = 'Failed to save.'; }
            });

            // Fallback input analyze
            btnAnalyzeText?.addEventListener('click', () => {
                const text = (fallbackInput.value || '').trim();
                if (!text) return;
                let assume = 'en-US';
                if (/\b(aku|saya|kamu|anda|dia|kami|kita|mereka|suka|cinta|makan|minum|pergi|lari|lihat|dengar)\b/i.test(text)) assume = 'id-ID';
                if (assume === 'id-ID') {
                    const eng = translateIdToEn(text);
                    transcriptEl.textContent = text;
                    englishEl.textContent = eng;
                    if (indoEl) indoEl.textContent = text;
                    analyze(eng);
                } else {
                    transcriptEl.textContent = text;
                    englishEl.textContent = text;
                    if (indoEl) indoEl.textContent = translateEnToId(text);
                    analyze(text);
                }
            });

            // Load entries & samples
            async function loadEntries(q=''){
                try{
                    const url = new URL('{{ route('tutor.entries') }}', window.location.origin);
                    if(q) url.searchParams.set('q', q);
                    const res = await fetch(url);
                    if(!res.ok) return;
                    tutorEntries = await res.json();
                    renderSamples(tutorEntries);
                }catch(_){/* ignore */}
            }
            function renderSamples(list){
                samples.innerHTML = '';
                const top = list.slice(0, 16);
                top.forEach(e => {
                    const btn = document.createElement('button');
                    btn.className = 'sample px-2 py-1 text-xs rounded bg-gray-100 hover:bg-gray-200';
                    btn.setAttribute('data-text', e.text_en);
                    btn.textContent = e.text_en;
                    samples.appendChild(btn);
                });
            }
            btnSearch?.addEventListener('click', ()=>{
                loadEntries((searchInput.value||'').trim());
            });
            searchInput?.addEventListener('keydown', (e)=>{
                if(e.key==='Enter'){ e.preventDefault(); btnSearch.click(); }
            });
            loadEntries();

            // Samples click
            samples?.addEventListener('click', (e) => {
                const btn = e.target.closest('.sample');
                if (!btn) return;
                const text = btn.getAttribute('data-text') || '';
                if (!text) return;
                const assumeId = /\b(aku|saya|kamu|anda|dia|kami|kita|mereka|suka|cinta|makan|minum|pergi|lari|lihat|dengar)\b/i.test(text);
                if (assumeId) {
                    transcriptEl.textContent = text;
                    const eng = translateIdToEn(text) || translateUsingDB('id', text) || text;
                    englishEl.textContent = eng;
                    if (indoEl) indoEl.textContent = text;
                    analyze(eng);
                } else {
                    transcriptEl.textContent = text;
                    englishEl.textContent = text;
                    if (indoEl) indoEl.textContent = translateEnToId(text) || translateUsingDB('en', text) || '-';
                    analyze(text);
                }
            });

            // AI Listen: record mic -> /tutor/ai/s2t -> fill panels
            let aiRecorder; let aiChunks = [];
            btnAIListen?.addEventListener('click', async () => {
                try {
                    const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
                    aiChunks = [];
                    aiRecorder = new MediaRecorder(stream, { mimeType: 'audio/webm' });
                    aiRecorder.ondataavailable = e => { if (e.data && e.data.size > 0) aiChunks.push(e.data); };
                    aiRecorder.onstop = async () => {
                        const blob = new Blob(aiChunks, { type: 'audio/webm' });
                        const fd = new FormData();
                        fd.append('file', blob, 'audio.webm');
                        fd.append('target_lang', 'en');
                        overlay.textContent = 'Processing audio with AI...';
                        try{
                            const res = await fetch('{{ route('tutor.ai.s2t') }}', { method:'POST', headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content}, body: fd });
                            const data = await res.json();
                            if (!res.ok) { overlay.textContent = data.error||'AI error'; return; }
                            const sttText = data.stt?.text || '';
                            const trEn = data.analysis?.translation?.translation_en || '';
                            const trId = data.analysis?.translation?.translation_id || '';
                            const expl = data.analysis?.translation?.explanation || '';
                            const g = data.analysis?.grammar || {};
                            const exs = data.analysis?.translation?.examples || [];
                            transcriptEl.textContent = sttText || '-';
                            englishEl.textContent = trEn || sttText || '-';
                            if (indoEl) indoEl.textContent = trId || '-';
                            const gramTense = g.tense ? `tense = ${g.tense}` : '';
                            const mainV = g.mainVerb ? `${g.mainVerb} = verb (base form)` : '';
                            grammarEl.textContent = [mainV, gramTense, expl ? `note: ${expl}` : ''].filter(Boolean).join(' | ');
                            vocabEl.textContent = (g.tokens||[]).filter(t=>t.pos==='PRON' || t.pos==='VERB').map(t=>`${t.text}/${t.pos}`).join(', ') || '-';
                            examplesEl.innerHTML=''; (exs||[]).forEach(ex=>{ const li=document.createElement('li'); li.textContent=ex; examplesEl.appendChild(li); });
                            overlay.textContent = 'AI done.';
                        }catch(e){ overlay.textContent = 'AI service unavailable.'; }
                    };
                    aiRecorder.start();
                    statusText.textContent = 'Recording (AI)'; dot?.classList.remove('bg-gray-400'); dot?.classList.add('bg-green-500');
                } catch(e) {
                    overlay.textContent = 'Mic permission denied for AI.'; statusText.textContent = 'Error'; dot?.classList.add('bg-red-500');
                }
            });
            btnAIStop?.addEventListener('click', () => {
                try { aiRecorder?.stop(); } catch(_) {}
                statusText.textContent = 'Stopped'; dot?.classList.remove('bg-green-500'); dot?.classList.add('bg-gray-400');
            });
        </script>
    @endpush
</x-app-layout>

