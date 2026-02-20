@extends('layouts.app')

@section('title', __('messages.welcome') ?? 'Portal de Noticias de IA')

@section('content')
    <header class="hero">
        <h1>{{ __('messages.hero_title') }}</h1>
        <p>{{ __('messages.hero_subtitle') }}</p>
    </header>

    <div class="news-grid">
        @forelse($news as $item)
            <article class="news-card">
                <img src="{{ $item->image ? asset('storage/'.$item->image) : 'https://images.unsplash.com/photo-1677442136019-21780ecad995?auto=format&fit=crop&q=80&w=800' }}" alt="{{ $item->title }}" class="card-img">
                <div class="card-content">
                    <div class="card-date">{{ $item->published_at?->format('d M, Y') ?? 'Hoy' }}</div>
                    <a href="{{ route('news.show', $item) }}" class="card-title">{{ $item->title }}</a>
                    <div class="card-excerpt">
                        {!! Str::limit(strip_tags($item->content), 120) !!}
                    </div>
                    <a href="{{ route('news.show', $item) }}" class="btn-read">{{ __('messages.read_more') }} &rarr;</a>
                </div>
            </article>
        @empty
            <div style="grid-column: 1/-1; text-align: center; padding: 4rem;">
                <p style="color: var(--text-muted)">{{ __('messages.no_news') }}</p>
            </div>
        @endforelse
    </div>
@endsection
