@foreach($messages->reverse() as $message)
    <div class="flex {{ $message->user_id === auth()->id() ? 'justify-end' : 'justify-start' }}">
        <div class="max-w-xs md:max-w-md px-4 py-2 rounded-lg {{ $message->user_id === auth()->id() ? 'bg-blue-500 text-white' : 'bg-gray-200 text-gray-800' }}">
            <p class="text-sm font-semibold">{{ $message->user->name }}</p>
            <p>{{ $message->content }}</p>
            <p class="text-xs opacity-75 mt-1">{{ $message->created_at->format('H:i') }}</p>
        </div>
    </div>
@endforeach