<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\DeepSeekService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DeepSeekController extends Controller
{
    public function __construct(private DeepSeekService $deepseek)
    {
    }

    /**
     * Проверка соединения с API
     */
    public function test(Request $request): JsonResponse
    {
        $apiKey = trim((string) $request->input('api_key', ''));
        $model = trim((string) $request->input('model', ''));

        $result = $this->deepseek->test(
            $apiKey !== '' ? $apiKey : null,
            $model !== '' ? $model : null
        );

        return response()->json($result, $result['success'] ? 200 : 400);
    }

    /**
     * Предложения SEO-полей
     */
    public function suggest(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'type' => 'required|string|in:post,page,product,category,tag',
            'title' => 'nullable|string|max:2000',
            'context' => 'nullable|string|max:5000',
            'content' => 'nullable|string|max:60000',
        ]);

        try {
            $suggestions = $this->deepseek->suggestSeo($validated);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }

        return response()->json([
            'success' => true,
            'suggestions' => $suggestions,
        ]);
    }

    /**
     * Форматирование статьи
     */
    public function format(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'content' => 'required|string|max:120000',
            'title' => 'nullable|string|max:2000',
        ]);

        try {
            $formatted = $this->deepseek->formatArticle($validated['content'], $validated['title'] ?? '');
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }

        return response()->json([
            'success' => true,
            'formatted' => $formatted,
        ]);
    }
}
