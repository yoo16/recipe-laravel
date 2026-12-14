<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Laravel\Ai\Exceptions\ProviderOverloadedException;
use Laravel\Ai\Exceptions\RateLimitedException;

use function Laravel\Ai\agent;

class AskController extends Controller
{
    // 使うモデル名。提供が終了したら、新しい名前に書き換える
    private const MODEL = 'gemini-3.5-flash-lite';

    /**
     * 質問(q)を Gemini に送り、答えを JSON で返す。
     */
    public function __invoke(Request $request): JsonResponse
    {
        $data = $request->validate(['q' => ['required', 'string', 'max:200']]);

        // API キーがないときは、AI を呼ばずに固定の文を返す(モック)
        if (! config('ai.providers.gemini.key')) {
            return response()->json(['answer' => "（モック）「{$data['q']}」へのダミーの答えです。"], options: JSON_UNESCAPED_UNICODE);
        }

        try {
            $response = agent(instructions: '日本語で、3文以内で簡潔に答えてください。')
                ->prompt($data['q'], provider: 'gemini', model: self::MODEL);
        } catch (ProviderOverloadedException) {
            // Gemini が混み合っている(502・503・504 など)。少し待てば直ることが多い
            return response()->json(['message' => 'AI が混み合っています。少し待ってから、もう一度お試しください。'], 503, options: JSON_UNESCAPED_UNICODE);
        } catch (RateLimitedException) {
            // 無料枠の回数の上限(429)
            return response()->json(['message' => 'AI の利用回数の上限に達しました。時間をあけて、もう一度お試しください。'], 429, options: JSON_UNESCAPED_UNICODE);
        }

        return response()->json(['answer' => (string) $response], options: JSON_UNESCAPED_UNICODE);
    }
}
