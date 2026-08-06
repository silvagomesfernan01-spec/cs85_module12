<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiContentService
{
    public function generateDraft(string $title, string $type = 'blog post', string $tone = 'professional'): string
    {
        $systemRole = match ($tone) {
            'professional' => 'You are a professional copywriter who writes clear, polished, businesslike content.',
            'casual' => 'You are a friendly, approachable writer who uses relaxed, conversational language.',
            'humorous' => 'You are a witty copywriter who writes lighthearted content with a sense of humor.',
            default => 'You are a skilled copywriter.',
        };

        $prompt = $this->buildPrompt($title, $type, $tone);

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . config('services.openai.key'),
            'Content-Type'  => 'application/json',
        ])->post(config('services.openai.url') . '/chat/completions', [
            'model' => config('services.openai.model'),
            'messages' => [
                ['role' => 'system', 'content' => $systemRole],
                ['role' => 'user', 'content' => $prompt],
            ],
        ]);

        if (! $response->successful()) {
            Log::error('OpenAI API call failed', [
                'status' => $response->status(),
                'body'   => $response->body(),
            ]);

            throw new \Exception('The request to generate content failed.');
        }

        return $response['choices'][0]['message']['content'] ?? 'No output received';
    }

    private function buildPrompt(string $title, string $type, string $tone): string
    {
        $task = match ($type) {
            'blog post' => "Write a blog post (3-4 short paragraphs) about: {$title}.",
            'meta description' => "Write a one-line SEO meta description (under 160 characters) for a page about: {$title}.",
            'email subject line' => "Write a short email subject line (under 60 characters) about: {$title}.",
            default => "Write a short piece of content about: {$title}.",
        };

        $toneInstruction = match ($tone) {
            'professional' => 'Keep the wording professional and polished.',
            'casual' => 'Keep the wording casual and conversational.',
            'humorous' => 'Keep the wording humorous and lighthearted.',
            default => 'Keep the wording clear and engaging.',
        };

        return $task . ' ' . $toneInstruction;
    }
}