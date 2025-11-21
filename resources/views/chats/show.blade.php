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

        // Відправка повідомлення
        messageForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const content = messageInput.value.trim();
            if (!content) return;

            fetch('{{ route("chats.send-message", $chat) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ content: content })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    messageInput.value = '';
                    // Просте оновлення - перезавантаження сторінки
                    location.reload();
                }
            })
            .catch(error => console.error('Error:', error));
        });

        // Автоматичне оновлення чату кожні 5 секунд
        setInterval(() => {
            fetch('{{ route("chats.show", $chat) }}?ajax=1')
                .then(response => response.text())
                .then(html => {
                    const tempDiv = document.createElement('div');
                    tempDiv.innerHTML = html;
                    const newMessages = tempDiv.querySelector('#chat-container').innerHTML;
                    const currentMessages = chatContainer.innerHTML;
                    
                    if (newMessages !== currentMessages) {
                        chatContainer.innerHTML = newMessages;
                        chatContainer.scrollTop = chatContainer.scrollHeight;
                    }
                });
        }, 1000);
    });
</script>
</x-app-layout>