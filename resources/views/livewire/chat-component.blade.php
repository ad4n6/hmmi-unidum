<div class="w-full max-w-6xl mx-auto p-4">
    <!-- Chat Interface -->
    <div class="bg-white rounded-lg shadow-lg h-[calc(100vh-200px)] flex flex-col">
        <!-- Chat Header -->
        <div class="flex items-center justify-between p-4 border-b border-gray-200 bg-gray-50 rounded-t-lg">
            <div class="flex items-center space-x-3">
                <div class="h-8 w-8 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center">
                    <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                    </svg>
                </div>
                <div>
                    <h2 class="text-lg font-semibold text-gray-900">DeepSeek Assistant</h2>
                    <p class="text-sm text-gray-600">AI-powered conversation</p>
                </div>
            </div>
            
            <div class="flex items-center space-x-2">
                @if(count($messages) > 0)
                    <button 
                        wire:click="clearChat"
                        class="px-3 py-1 text-xs bg-red-100 text-red-700 rounded-full hover:bg-red-200 transition duration-200"
                        title="Clear conversation"
                    >
                        <svg class="h-3 w-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        Clear
                    </button>
                @endif
                
                <div class="px-3 py-1 text-xs bg-green-100 text-green-700 rounded-full">
                    <svg class="h-3 w-3 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                        <circle cx="10" cy="10" r="3"></circle>
                    </svg>
                    Connected
                </div>
            </div>
        </div>

        <!-- Messages Container -->
        <div class="flex-1 overflow-y-auto p-6 space-y-4 bg-gray-50" id="messages-container">
            @if(count($messages) === 0)
                <div class="text-center text-gray-500 py-12">
                    <div class="mx-auto mb-6 flex h-20 w-20 items-center justify-center rounded-full bg-blue-100">
                        <svg class="h-10 w-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-medium text-gray-900 mb-2">Welcome to AI Assistant</h3>
                    <p class="text-gray-600 mb-4">Start a conversation by typing your message below.</p>
                    <div class="text-sm text-gray-500">
                        <p>💡 Try asking about:</p>
                        <div class="flex flex-wrap justify-center gap-2 mt-2">
                            <span class="px-2 py-1 bg-white rounded-full text-xs">General questions</span>
                            <span class="px-2 py-1 bg-white rounded-full text-xs">Code help</span>
                            <span class="px-2 py-1 bg-white rounded-full text-xs">Writing assistance</span>
                            <span class="px-2 py-1 bg-white rounded-full text-xs">Problem solving</span>
                        </div>
                    </div>
                </div>
            @endif

            @foreach($messages as $index => $message)
                <div class="flex {{ $message['role'] === 'user' ? 'justify-end' : 'justify-start' }}">
                    <div class="flex items-start space-x-2 max-w-[80%]">
                        @if($message['role'] === 'assistant')
                            <div class="flex-shrink-0 h-8 w-8 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center">
                                <svg class="h-4 w-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                                </svg>
                            </div>
                        @endif
                        
                        <div class="rounded-lg px-4 py-3 {{ $message['role'] === 'user' ? 'bg-blue-600 text-white ml-auto' : 'bg-white text-gray-900 shadow-sm border' }}">
                            <div class="whitespace-pre-wrap break-words">{{ $message['content'] }}</div>
                            <div class="text-xs mt-2 {{ $message['role'] === 'user' ? 'text-blue-100' : 'text-gray-500' }}">
                                {{ \Carbon\Carbon::parse($message['timestamp'])->format('H:i') }}
                            </div>
                        </div>
                        
                        @if($message['role'] === 'user')
                            <div class="flex-shrink-0 h-8 w-8 bg-gray-600 rounded-full flex items-center justify-center">
                                <svg class="h-4 w-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach

            @if($isLoading)
                <div class="flex justify-start">
                    <div class="flex items-start space-x-2">
                        <div class="flex-shrink-0 h-8 w-8 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center">
                            <svg class="h-4 w-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                            </svg>
                        </div>
                        <div class="bg-white rounded-lg px-4 py-3 shadow-sm border">
                            <div class="flex items-center space-x-2">
                                <div class="flex space-x-1">
                                    <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce"></div>
                                    <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.1s"></div>
                                    <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.2s"></div>
                                </div>
                                <span class="text-sm text-gray-500">AI is thinking...</span>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Error Display -->
        @if($error)
            <div class="mx-6 mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                <div class="flex">
                    <svg class="h-5 w-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div class="ml-3">
                        <p class="text-sm text-red-800">{{ $error }}</p>
                        @if(str_contains($error, 'not configured'))
                            <div class="mt-2 text-xs text-red-700">
                                <p>To fix this:</p>
                                <ol class="list-decimal list-inside mt-1">
                                    <li>Get your API key from <a href="https://openrouter.ai/keys" target="_blank" class="underline">OpenRouter</a></li>
                                    <li>Add <code class="bg-gray-100 px-1 rounded">OPENROUTER_API_KEY=your_key_here</code> to your .env file</li>
                                    <li>Restart your Laravel server</li>
                                </ol>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        <!-- Input Form -->
        <div class="border-t border-gray-200 p-4 bg-white rounded-b-lg">
            <form wire:submit="sendMessage" class="flex space-x-3">
                <div class="flex-1 relative">
                    <input 
                        type="text" 
                        wire:model="input" 
                        placeholder="Type your message here..."
                        class="w-full p-3 pr-12 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 resize-none"
                        wire:loading.attr="disabled"
                        wire:target="sendMessage"
                        @if(!config('services.openrouter.api_key')) disabled @endif
                    >
                    <div class="absolute right-3 top-1/2 transform -translate-y-1/2 text-xs text-gray-400">
                        
                    </div>
                </div>
                <button 
                    type="submit" 
                    class="px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg hover:from-blue-700 hover:to-purple-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed transition duration-200 flex items-center space-x-2"
                    wire:loading.attr="disabled"
                    wire:target="sendMessage"
                    @if(!config('services.openrouter.api_key')) disabled @endif
                >
                    <span wire:loading.remove wire:target="sendMessage">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                        </svg>
                    </span>
                    <span wire:loading wire:target="sendMessage">
                        <svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </span>
                    <span class="hidden sm:inline">Send</span>
                </button>
            </form>
            @error('input') 
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p> 
            @enderror
        </div>
    </div>

    <script>
        // Auto-scroll to bottom when new messages are added
        document.addEventListener('livewire:updated', () => {
            const container = document.getElementById('messages-container');
            if (container) {
                container.scrollTop = container.scrollHeight;
            }
        });

        // Submit form on Enter key press
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                const input = document.querySelector('input[wire\\:model="input"]');
                if (input === document.activeElement && input.value.trim()) {
                    e.preventDefault();
                    input.closest('form').dispatchEvent(new Event('submit'));
                }
            }
        });
    </script>
</div>
