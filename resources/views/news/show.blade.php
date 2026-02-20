@extends('layouts.app')

@section('title', $news->title)

@section('content')
    <article style="max-width: 800px; margin: 4rem auto;">
        <header style="margin-bottom: 3rem; text-align: center;">
            <div style="color: var(--primary-accent); font-weight: 600; margin-bottom: 1rem;">
                {{ $news->published_at?->format('d M, Y') ?? 'Hoy' }} • {{ $news->author ?? 'Redacción' }}
            </div>
            <h1 style="font-size: 3rem; line-height: 1.1; margin-bottom: 2rem;">{{ $news->title }}</h1>
            
            @if($news->image)
                <img src="{{ asset('storage/'.$news->image) }}" alt="{{ $news->title }}" style="width: 100%; border-radius: 1.5rem; margin-bottom: 2rem;">
            @else
                 <img src="https://images.unsplash.com/photo-1677442136019-21780ecad995?auto=format&fit=crop&q=80&w=1200" alt="{{ $news->title }}" style="width: 100%; border-radius: 1.5rem; margin-bottom: 2rem;">
            @endif
        </header>

        <div class="content" style="font-size: 1.125rem; color: var(--text-main);">
            {!! $news->content !!}
        </div>

        <div style="margin-top: 4rem; padding-top: 2rem; border-top: 1px solid var(--glass-border); text-align: center;">
            <a href="{{ route('news.index') }}" class="btn-read">&larr; {{ __('messages.back_to_news') }}</a>
        </div>
    </article>
@endsection
