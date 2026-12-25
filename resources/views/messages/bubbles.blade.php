@foreach ($messages as $message)
    <div @class(['bubble', 'mine' => $message->sender_id === auth()->id()]) data-id="{{ $message->id }}">
        <div style="white-space: pre-line">{{ $message->body }}</div>
        <div class="small opacity-75">{{ Format::date($message->created_at, true) }}</div>
    </div>
@endforeach
