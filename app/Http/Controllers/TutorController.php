<?php

namespace App\Http\Controllers;

use App\Models\TutorEntry;
use App\Models\PracticeHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class TutorController extends Controller
{
    public function dictionary()
    {
        return view('tutor.dictionary');
    }

    public function historyPage(Request $request)
    {
        $items = PracticeHistory::where('user_id', $request->user()->id)
            ->latest()->limit(50)->get();
        return view('tutor.history', compact('items'));
    }

    public function entries(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $query = TutorEntry::query()->orderBy('type')->orderBy('text_en');
        if ($q !== '') {
            $query->where(function ($qb) use ($q) {
                $qb->where('text_en', 'like', "%$q%")
                   ->orWhere('text_id', 'like', "%$q%")
                   ->orWhere('note', 'like', "%$q%");
            });
        }
        return response()->json($query->limit(200)->get(['type','text_en','text_id','note']));
    }

    public function storeHistory(Request $request)
    {
        $data = $request->validate([
            'transcript' => 'nullable|string',
            'english_text' => 'nullable|string',
            'indo_text' => 'nullable|string',
            'grammar' => 'nullable|string',
            'vocabulary' => 'nullable|string',
            'examples' => 'nullable|string',
        ]);
        $data['user_id'] = $request->user()->id;
        PracticeHistory::create($data);
        return response()->json(['ok' => true]);
    }

    public function aiExplain(Request $request)
    {
        $validated = $request->validate([
            'text' => 'required|string',
            'src_lang' => 'nullable|string',
        ]);
        $base = rtrim(config('services.ai.base_url', env('AI_BASE_URL', 'http://127.0.0.1:8001')), '/');
        try {
            $resp = Http::timeout(30)->post($base.'/explain', $validated);
            return response()->json($resp->json(), $resp->status());
        } catch (\Throwable $e) {
            return response()->json([
                'error' => 'AI service unavailable',
                'message' => 'Cannot reach AI service at '.$base,
                'suggestion' => 'Start it locally (uvicorn ai_service.main:app --host 127.0.0.1 --port 8001) or set AI_BASE_URL, then run php artisan config:clear',
                'detail' => config('app.debug') ? $e->getMessage() : null,
            ], 502);
        }
    }

    public function aiS2T(Request $request)
    {
        $request->validate([
            'file' => 'required|file',
            'target_lang' => 'sometimes|string',
        ]);
        $base = rtrim(config('services.ai.base_url', env('AI_BASE_URL', 'http://127.0.0.1:8001')), '/');
        try {
            $file = $request->file('file');
            $target = $request->input('target_lang', 'en');
            $resp = Http::timeout(60)
                ->attach('file', file_get_contents($file->getRealPath()), $file->getClientOriginalName())
                ->post($base.'/s2t', [ 'target_lang' => $target ]);
            return response()->json($resp->json(), $resp->status());
        } catch (\Throwable $e) {
            return response()->json([
                'error' => 'AI service unavailable',
                'message' => 'Cannot reach AI service at '.$base,
                'suggestion' => 'Start it locally (uvicorn ai_service.main:app --host 127.0.0.1 --port 8001) or set AI_BASE_URL, then run php artisan config:clear',
                'detail' => config('app.debug') ? $e->getMessage() : null,
            ], 502);
        }
    }

    public function aiHealth(Request $request)
    {
        $base = rtrim(config('services.ai.base_url', env('AI_BASE_URL', 'http://127.0.0.1:8001')), '/');
        try {
            $resp = Http::timeout(5)->get($base.'/');
            $json = $resp->json();
            if ($resp->successful()) {
                return response()->json([
                    'ok' => (bool)($json['ok'] ?? false),
                    'service' => $json['service'] ?? null,
                    'base_url' => $base,
                ], 200);
            }
            return response()->json([
                'ok' => false,
                'message' => 'AI service responded with error',
                'status' => $resp->status(),
                'base_url' => $base,
            ], 502);
        } catch (\Throwable $e) {
            return response()->json([
                'ok' => false,
                'message' => 'Cannot reach AI service',
                'base_url' => $base,
                'suggestion' => 'Start it locally (uvicorn ai_service.main:app --host 127.0.0.1 --port 8001) or set AI_BASE_URL to a running host, then run php artisan config:clear',
                'detail' => config('app.debug') ? $e->getMessage() : null,
            ], 503);
        }
    }
}
