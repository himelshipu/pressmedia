@foreach ($updates as $update)
    <li id="update-{{ $update->id }}">
        <time datetime="{{ $update->created_at->toIso8601String() }}">{{ \App\Support\BanglaDate::time($update->created_at) }} · {{ \App\Support\BanglaDate::date($update->created_at) }}</time>
        @if ($update->title)
            <h3>{{ $update->title }}</h3>
        @endif
        <p>{{ $update->content }}</p>
    </li>
@endforeach
