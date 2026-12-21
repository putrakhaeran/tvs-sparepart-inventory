<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Sparepart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class RagController extends Controller
{
    public function search(Request $request)
    {
        $validated = $request->validate([
            'query' => 'required|string|max:255',
        ]);

        $spareparts = Sparepart::with('category')->get();

        $response = Http::timeout(30)->post(
            rtrim(config('services.ai_service.url'), '/') . '/api/rag/search',
            [
                'query' => $validated['query'],
                'spareparts' => $spareparts->toArray(),
            ]
        );

        if ($response->failed()) {
            return response()->json([
                'success' => false,
                'message' => 'Layanan RAG mengalami kendala.',
            ], 502);
        }

        return response()->json($response->json());
    }
}