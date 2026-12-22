<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Customer Comments</title>
    <style>
        body { font-family: sans-serif; margin: 2rem; }

        .ship-dates { display: flex; flex-wrap: wrap; align-items: center; gap: 1rem; margin-bottom: 1rem; }
        .ship-dates button { padding: 0.5rem 0.75rem; font: inherit; cursor: pointer; }
        .ship-dates [role="status"] { white-space: pre-line; }
        .ship-dates .error { color: #b00020; }

        .filters { display: flex; flex-wrap: wrap; gap: 0.5rem; }
        .filters a { padding: 0.5rem 0.75rem; border: 1px solid #555; border-radius: 4px; color: #222; text-decoration: none; }
        .filters a:hover { background: #eee; }
        .filters a[aria-current] { background: #222; color: #fff; }

        .comments { display: flex; flex-direction: column; margin: 0; padding: 0; list-style: none; }
        .comment { display: flex; flex-wrap: wrap; gap: 0.5rem 1.5rem; padding: 0.75rem 0; border-bottom: 1px solid #ddd; }
        .comment-order { flex: 0 0 5rem; font-weight: bold; }
        .comment-text { flex: 1 1 20rem; min-width: 0; overflow-wrap: anywhere; }
        .comment-date { flex: 0 0 11rem; }
    </style>
</head>
<body>
    <h1>Customer Comments</h1>

    <form class="ship-dates" method="post" action="{{ url('/ship-dates') }}">
        @csrf
        <button>Populate Ship Dates</button>
        @if (session('status'))
            <span role="status">{{ session('status') }}</span>
        @endif
        @if (session('error'))
            <span class="error" role="alert">{{ session('error') }}</span>
        @endif
    </form>

    <nav class="filters" aria-label="Filter by category">
        <a href="{{ url('/') }}" @if (! $selected) aria-current="page" @endif>
            All ({{ $groups->flatten(1)->count() }})
        </a>
        @foreach ($labels as $category => $label)
            <a href="{{ url('/?category='.$category) }}" @if ($selected === $category) aria-current="page" @endif>
                {{ $label }} ({{ $groups->get($category, collect())->count() }})
            </a>
        @endforeach
    </nav>

    @foreach ($visibleLabels as $category => $label)
        <section>
            <h2>{{ $label }}</h2>

            <ul class="comments">
                @forelse ($groups->get($category, []) as $order)
                    <li class="comment">
                        <span class="comment-order">{{ $order->orderid }}</span>
                        <span class="comment-text">{{ $order->comments }}</span>
                        <span class="comment-date">Ships: {{ $order->shipdate_expected }}</span>
                    </li>
                @empty
                    <li class="comment">No comments in this category.</li>
                @endforelse
            </ul>
        </section>
    @endforeach
</body>
</html>
