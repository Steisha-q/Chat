<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $chat->title ?? 'Chat' }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <!-- Чат контейнер -->
                    <div id="chat-container" class="h-96 overflow-y-auto mb-4 border rounded-lg p-4 space-y-4">
                        @foreach($messages->reverse() as $message)
                            <div class="flex {{ $message->user_id === auth()->id() ? 'justify-end' : 'justify-start' }}">
                                <div class="max-w-xs md:max-w-md px-4 py-2 rounded-lg {{ $message->user_id === auth()->id() ? 'bg-blue-500 text-white' : 'bg-gray-200 text-gray-800' }}">
                                    <p class="text-sm font-semibold">{{ $message->user->name }}</p>
                                    <p>{{ $message->content }}</p>
                                    <p class="text-xs opacity-75 mt-1">{{ $message->created_at->format('H:i') }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Форма відправки повідомлення -->
                    <form id="message-form" class="flex space-x-2">
                        @csrf
                        <input type="text" 
                               id="message-input" 
                               name="content" 
                               placeholder="Type your message..." 
                               class="flex-1 border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                               required>
                        <button type="submit" 
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Send
                        </button>
                    </form>

                    <!-- Відлагодження -->
                    <div id="debug" class="mt-4 p-2 bg-gray-100 rounded text-sm"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const chatContainer = document.getElementById('chat-container');
        const messageForm = document.getElementById('message-form');
        const messageInput = document.getElementById('message-input');

        // Прокрутка вниз
        chatContainer.scrollTop = chatContainer.scrollHeight;

        // Функція додавання повідомлення
        function addMessage(message, isCurrentUser) {
            console.log('Adding message to chat:', message);
            
            const messageDiv = document.createElement('div');
            messageDiv.className = 'flex ' + (isCurrentUser ? 'justify-end' : 'justify-start');
            
            const messageContent = `
                <div class="max-w-xs md:max-w-md px-4 py-2 rounded-lg ${isCurrentUser ? 'bg-blue-500 text-white' : 'bg-gray-200 text-gray-800'}">
                    <p class="text-sm font-semibold">${message.user.name}</p>
                    <p>${message.content}</p>
                    <p class="text-xs opacity-75 mt-1">${new Date().toLocaleTimeString()}</p>
                </div>
            `;
            
            messageDiv.innerHTML = messageContent;
            chatContainer.appendChild(messageDiv);
            chatContainer.scrollTop = chatContainer.scrollHeight;
        }

        // WebSocket підключення
        console.log('Initializing WebSocket connection');

        // Чекаємо на ініціалізацію Echo
        setTimeout(function() {
            if (window.Echo && typeof window.Echo.join === 'function') {
                try {
                    console.log('Connecting to WebSocket channel: chat.{{ $chat->id }}');
                    
                    const channel = window.Echo.join('chat.{{ $chat->id }}');
                    
                    console.log('✅ Successfully joined WebSocket channel');

                    // Слухаємо нові повідомлення
                    channel.listen('.message.sent', function(e) {
                        console.log('📨 New message received via WebSocket:', e);
                        
                        // Додаємо повідомлення тільки якщо воно не від поточного користувача
                        if (e.message.user_id !== {{ auth()->id() }}) {
                            addMessage(e.message, false);
                        }
                    });

                    // Відладка користувачів
                    channel.here(function(users) {
                        console.log('Users currently in chat:', users);
                    });

                    channel.joining(function(user) {
                        console.log('User joining:', user.name);
                    });

                    channel.leaving(function(user) {
                        console.log('User leaving:', user.name);
                    });

                } catch (error) {
                    console.error('WebSocket connection error:', error);
                }
            } else {
                console.error('Echo is not properly initialized');
            }
        }, 500);

        // Відправка повідомлення
        messageForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const content = messageInput.value.trim();
            if (!content) {
                alert('Please enter a message');
                return;
            }

            console.log('Sending message:', content);

            fetch('{{ route("chats.send-message", $chat) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ content: content })
            })
            .then(function(response) {
                return response.json();
            })
            .then(function(data) {
                console.log('Message send response:', data);
                if (data.success) {
                    messageInput.value = '';
                    // Додаємо повідомлення локально
                    addMessage(data.message, true);
                }
            })
            .catch(function(error) {
                console.error('Error sending message:', error);
            });
        });

        console.log('Chat interface initialized');
    });
</script>
</x-app-layout>