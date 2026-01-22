<?php

namespace App\Http\Controllers;

use App\Http\Requests\AIGenerateRequest;
use App\Services\OpenAIService;
use App\Models\AIRequestLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Cache\Repository as Cache;

class AIController extends Controller
{
    protected $openAIService;
    protected $cache;

    public function __construct(OpenAIService $openAIService, Cache $cache)
    {
        $this->openAIService = $openAIService;
        $this->cache = $cache;
    }

    /**
     * Generate AI content based on user prompt
     * 
     * @param AIGenerateRequest $request
     * @return JsonResponse
     */
    public function generate(AIGenerateRequest $request): JsonResponse
    {
        $userId = $request->input('user_id', $request->ip());
        $prompt = $request->input('prompt');
        $type = $request->input('type', 'general');

        // Rate limiting check (10 requests per hour)
        $key = 'ai_generate:' . $userId;
        $expiresKey = $key . ':expires';
        $attempts = $this->cache->get($key, 0);
        $expiresAt = $this->cache->get($expiresKey, 0);
        
        // Reset if the hour window has passed
        if ($expiresAt < time()) {
            $attempts = 0;
            $expiresAt = time() + 3600; // 1 hour from now
        }
        
        if ($attempts >= 10) {
            $remaining = max(0, $expiresAt - time());
            
            return response()->json([
                'success' => false,
                'error' => 'Rate limit exceeded',
                'message' => "Too many requests. Please try again in {$remaining} seconds.",
                'retry_after' => $remaining
            ], 429);
        }

        // Increment attempts and set expiration
        $this->cache->put($key, $attempts + 1, 3600);
        $this->cache->put($expiresKey, $expiresAt, 3600);

        try {
            // Log the request
            $log = AIRequestLog::create([
                'user_id' => $userId,
                'prompt' => $prompt,
                'type' => $type,
                'status' => 'processing',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            // Generate AI response
            $response = $this->openAIService->generate($prompt, $type);

            // Update log with success
            $log->update([
                'status' => 'completed',
                'response' => $response,
                'tokens_used' => $this->openAIService->getLastTokensUsed(),
            ]);

            return response()->json([
                'success' => true,
                'data' => [
                    'response' => $response,
                    'type' => $type,
                    'tokens_used' => $this->openAIService->getLastTokensUsed(),
                    'request_id' => $log->id,
                ]
            ], 200);

        } catch (\Exception $e) {
            // Log error
            error_log('AI Generation Error: ' . $e->getMessage() . ' | User: ' . $userId . ' | Prompt: ' . substr($prompt, 0, 100));

            // Update log with error
            if (isset($log)) {
                $log->update([
                    'status' => 'failed',
                    'error_message' => $e->getMessage(),
                ]);
            }

            return response()->json([
                'success' => false,
                'error' => 'AI generation failed',
                'message' => 'An error occurred while generating the response. Please try again later.',
                'details' => env('APP_DEBUG', false) ? $e->getMessage() : null,
            ], 500);
        }
    }
}

