<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatComponent extends Component
{
    public $messages = [];
    public $input = '';
    public $isLoading = false;
    public $error = null;

    protected $rules = [
        'input' => 'required|string|max:2000',
    ];

    public function mount()
    {
        $this->messages = [];
        $this->messages[] = [
            'role' => 'system',
            'content' => 'You are a friendly assistant. You always respond with bahasa indonesia',
            'timestamp' => now()->toISOString()
        ];
        
        // Check if API key is configured
        if (!config('services.openrouter.api_key')) {
            $this->error = 'OpenRouter API key is not configured. Please add OPENROUTER_API_KEY to your .env file.';
        }
    }

    public function sendMessage()
    {
        $apiKey = config('services.openrouter.api_key');
        
        if (!$apiKey) {
            $this->error = 'OpenRouter API key is not configured.';
            return;
        }

        $this->validate(['input' => 'required|string|max:2000']);

        // Add user message
        $this->messages[] = [
            'role' => 'user',
            'content' => trim($this->input),
            'timestamp' => now()->toISOString()
        ];

        $userInput = $this->input;
        $this->input = '';
        $this->isLoading = true;
        $this->error = null;

        try {
            $response = Http::timeout(30)->withHeaders([
                'Authorization' => "Bearer {$apiKey}",
                'HTTP-Referer' => config('app.url', 'https://yourdomain.com'),
                'X-Title' => config('app.name', 'Laravel Chat'),
                'Content-Type' => 'application/json',
            ])->post('https://openrouter.ai/api/v1/chat/completions', [
                'model' => 'deepseek/deepseek-chat',
                'messages' => collect($this->messages)->map(function($msg) {
                    return [
                        'role' => $msg['role'],
                        'content' => $msg['content']
                    ];
                })->toArray(),
                'stream' => false,
                'max_tokens' => 1000,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                if (isset($data['choices'][0]['message']['content'])) {
                    $this->messages[] = [
                        'role' => 'assistant',
                        'content' => $data['choices'][0]['message']['content'],
                        'timestamp' => now()->toISOString()
                    ];
                } else {
                    $this->error = 'Received empty response from AI service.';
                }
            } else {
                $errorData = $response->json();
                $errorMessage = $errorData['error']['message'] ?? 'Failed to get AI response';
                $this->error = $errorMessage;
                
                Log::error('OpenRouter API error', [
                    'status' => $response->status(),
                    'error' => $errorData
                ]);
            }

        } catch (\Exception $e) {
            Log::error('Chat error', ['error' => $e->getMessage()]);
            $this->error = 'Something went wrong. Please try again.';
        } finally {
            $this->isLoading = false;
        }
    }

    public function clearChat()
    {
        $this->messages = [];
        $this->error = null;
    }

    public function render()
    {
        return view('livewire.chat-component')
            ->layout('livewire.layouts.chat');
    }
}
