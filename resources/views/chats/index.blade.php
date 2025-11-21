<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Chats') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-semibold">Your Chats</h3>
                        <a href="{{ route('chats.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            New Chat
                        </a>
                    </div>

                    @if($chats->count() > 0)
                        <div class="space-y-4">
                            @foreach($chats as $chat)
                                <a href="{{ route('chats.show', $chat) }}" class="block p-4 border rounded-lg hover:bg-gray-50 transition">
                                    <div class="flex justify-between items-center">
                                        <div>
                                            <h4 class="font-semibold">
                                                {{ $chat->title ?? 'Private Chat' }}
                                            </h4>
                                            <p class="text-sm text-gray-600">
                                                Type: {{ $chat->type }}
                                            </p>
                                        </div>
                                        <span class="text-sm text-gray-500">
    {{ $chat->users->count() }} participants
</span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500">You don't have any chats yet.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>