<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Sparepart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class OcrValidationController extends Controller
{
    public function validateSpareparts(Request $request)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Hanya admin yang dapat memvalidasi sparepart.',
            ], 403);
        }

        $validated = $request->validate([
            'codes' => 'required|array|min:1',
            'codes.*' => 'required|string|distinct',
        ]);

        return response()->json([
            'message' => 'Pemeriksaan kode sparepart selesai.',
            ...$this->checkSpareparts($validated['codes']),
        ]);
    }

    private function checkSpareparts(array $codes): array
    {
        $codes = array_values(array_unique(array_filter(
            array_map(fn ($code) => trim($code), $codes),
            fn ($code) => $code !== ''
        )));

        $spareparts = Sparepart::with('category:id,name')
            ->whereIn('part_number', $codes)
            ->get([
                'id',
                'category_id',
                'part_number',
                'name',
                'unit',
            ]);

        $foundCodes = $spareparts
            ->pluck('part_number')
            ->all();

        $notFoundCodes = array_values(
            array_diff($codes, $foundCodes)
        );

        return [
            'summary' => [
                'total_codes' => count($codes),
                'found' => count($foundCodes),
                'not_found' => count($notFoundCodes),
            ],
            'found_spareparts' => $spareparts,
            'not_found_codes' => $notFoundCodes,
        ];
    }

        public function extractInvoice(Request $request)
    {
        set_time_limit(180);

        \Illuminate\Support\Facades\Log::info('OCR_TIMEOUT_CHECK', [
            'max_execution_time' => ini_get('max_execution_time'),
            'controller' => __FILE__,
        ]);

        if ($request->user()->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Hanya admin yang dapat memproses faktur OCR.',
            ], 403);
        }

        $validated = $request->validate([
            'file' => 'required|image|mimes:jpeg,jpg,png,webp|max:10240',
        ]);

        try {
            $response = Http::timeout(120)
                ->attach(
                    'file',
                    file_get_contents($validated['file']->getRealPath()),
                    $validated['file']->getClientOriginalName()
                )
                ->post(
                    rtrim(config('services.ai_service.url'), '/') . '/api/ocr/extract'
                );

            if ($response->failed()) {
                \Illuminate\Support\Facades\Log::error('AI_OCR_FAILED', [
                    'status' => $response->status(),
                    'body' => mb_substr($response->body(), 0, 2000),
                ]);

                return response()->json([
                    'message' => 'Gagal memproses faktur melalui AI Service.',
                    'ai_service_response' => $response->json(),
                ], $response->status());
            }

            $ocrResult = $response->json();

            if (!is_array($ocrResult) || !($ocrResult['success'] ?? false)) {
                return response()->json([
                    'message' => 'Hasil OCR tidak berhasil diproses.',
                    'ai_service_response' => $ocrResult,
                ], 502);
            }

            $codes = collect(data_get($ocrResult, 'invoice.items', []))
                ->pluck('code')
                ->filter(fn ($code) => is_string($code) && trim($code) !== '')
                ->map(fn ($code) => trim($code))
                ->unique()
                ->values()
                ->all();

            $ocrResult['database_validation'] = $this->checkSpareparts($codes);

            $spareparts = Sparepart::with('category')->get();

            $matchingResponse = Http::timeout(30)->post(
                rtrim(config('services.ai_service.url'), '/') . '/api/ocr/match',
                [
                    'invoice' => $ocrResult['invoice'],
                    'spareparts' => $spareparts->toArray(),
                ]
            );

            if ($matchingResponse->failed()) {
                return response()->json([
                    'message' => 'Pencocokan sparepart melalui RAG gagal.',
                    'ai_service_response' => $matchingResponse->json(),
                ], 502);
            }

            $ocrResult['rag_matching'] = $matchingResponse->json('matching');

            return response()->json($ocrResult);

        } catch (\Illuminate\Http\Client\ConnectionException $exception) {
            return response()->json([
                'message' => 'AI Service tidak dapat dihubungi.',
            ], 503);
        }
    }
}