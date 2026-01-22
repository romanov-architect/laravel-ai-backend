<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

class OpenAIService
{
    protected $client;
    protected $apiKey;
    protected $baseUrl = 'https://api.openai.com/v1';
    protected $lastTokensUsed = 0;

    public function __construct()
    {
        $this->apiKey = $this->getEnv('OPENAI_API_KEY');
        $this->client = new Client([
            'base_uri' => $this->baseUrl,
            'headers' => [
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ],
            'timeout' => 30,
        ]);
    }

    /**
     * Get environment variable
     */
    protected function getEnv(string $key, $default = null)
    {
        $value = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);
        return $value !== false ? $value : $default;
    }

    /**
     * Generate AI response based on prompt and type
     * 
     * @param string $prompt
     * @param string $type
     * @return string
     * @throws \Exception
     */
    public function generate(string $prompt, string $type = 'general'): string
    {
        if (empty($this->apiKey)) {
            throw new \Exception('OpenAI API key is not configured.');
        }

        $systemPrompt = $this->getSystemPrompt($type);
        $messages = [
            [
                'role' => 'system',
                'content' => $systemPrompt,
            ],
            [
                'role' => 'user',
                'content' => $prompt,
            ],
        ];

        try {
            $response = $this->client->post('/chat/completions', [
                'json' => [
                    'model' => $this->getEnv('OPENAI_MODEL', 'gpt-3.5-turbo'),
                    'messages' => $messages,
                    'max_tokens' => (int) $this->getEnv('OPENAI_MAX_TOKENS', 500),
                    'temperature' => (float) $this->getEnv('OPENAI_TEMPERATURE', 0.7),
                ],
            ]);

            $data = json_decode($response->getBody()->getContents(), true);

            if (!isset($data['choices'][0]['message']['content'])) {
                throw new \Exception('Invalid response from OpenAI API.');
            }

            // Store tokens used
            $this->lastTokensUsed = $data['usage']['total_tokens'] ?? 0;

            return trim($data['choices'][0]['message']['content']);

        } catch (GuzzleException $e) {
            error_log('OpenAI API Error: ' . $e->getMessage() . ' | Code: ' . $e->getCode());

            if ($e->getCode() === 429) {
                throw new \Exception('OpenAI API rate limit exceeded. Please try again later.');
            }

            if ($e->getCode() === 401) {
                throw new \Exception('OpenAI API authentication failed. Please check your API key.');
            }

            throw new \Exception('Failed to communicate with OpenAI API: ' . $e->getMessage());
        }
    }

    /**
     * Get system prompt based on type
     * 
     * @param string $type
     * @return string
     */
    protected function getSystemPrompt(string $type): string
    {
        return match ($type) {
            'summarize' => 'You are a helpful assistant that provides concise and accurate summaries. Summarize the given content clearly and comprehensively.',
            'content' => 'You are a creative content writer. Generate engaging and well-structured content based on the user\'s request.',
            'support' => 'You are a customer support assistant. Provide helpful, professional, and empathetic responses to user inquiries.',
            default => 'You are a helpful AI assistant. Provide clear, accurate, and helpful responses to user queries.',
        };
    }

    /**
     * Get the last tokens used count
     * 
     * @return int
     */
    public function getLastTokensUsed(): int
    {
        return $this->lastTokensUsed;
    }
}

