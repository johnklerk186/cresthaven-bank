@extends('layouts.site')

@section('title', $article['title'].' · '.config('app.name'))

@section('content')
<section class="page-hero" style="background-image: url('{{ asset($article['image']) }}');">
    <div class="site-container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">{{ __('Home') }}</a><span>/</span><a href="{{ route('news.index') }}">{{ __('News') }}</a><span>/</span><span>{{ $article['category'] }}</span>
        </nav>
        <h1>{{ $article['title'] }}</h1>
    </div>
</section>

<article class="section">
    <div class="site-container-narrow">
        <div class="media-meta" style="display: flex; align-items: baseline; gap: 12px; margin-bottom: 24px;">
            <span class="cat" style="color: var(--primary); font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; font-size: 0.72rem;">{{ $article['category'] }}</span>
            <time style="font-size: 0.8rem; color: var(--text-light);">{{ $article['date'] }}</time>
        </div>
        <p style="font-size: 1.15rem; color: var(--text); line-height: 1.7; margin-bottom: 28px;">{{ $article['excerpt'] }}</p>

        <figure style="margin: 0 0 32px; border: 1px solid var(--border); overflow: hidden;">
            <img src="{{ asset($article['image']) }}" alt="{{ $article['title'] }}" style="width: 100%; aspect-ratio: 16 / 9; object-fit: cover;" loading="lazy" width="1600" height="900">
        </figure>

        <div style="display: flex; flex-direction: column; gap: 18px; border-top: 1px solid var(--border); padding-top: 30px;">
            @foreach($article['body'] as $paragraph)
                <p>{{ $paragraph }}</p>
            @endforeach
        </div>

        <div class="card" style="margin-top: 44px; display: flex; align-items: center; justify-content: space-between; gap: 20px; flex-wrap: wrap;">
            <div>
                <h3 style="margin-bottom: 4px;">{{ __('Questions about this article?') }}</h3>
                <p style="font-size: 0.85rem; margin: 0;">{{ __('Our team is happy to help, reach out any time.') }}</p>
            </div>
            <a href="{{ route('contact') }}" class="btn btn-outline">{{ __('Contact Us') }}</a>
        </div>

        <p style="margin-top: 28px;"><a href="{{ route('news.index') }}" class="card-link"><i class="fas fa-arrow-left"></i> {{ __('All news') }}</a></p>
    </div>
</article>

@if(! empty($related))
    <section class="section section-alt">
        <div class="site-container">
            <div class="section-head">
                <span class="eyebrow">{{ __('Keep Reading') }}</span>
                <h2>{{ __('Related Articles') }}</h2>
                <span class="accent-bar"></span>
            </div>
            <div class="lgrid grid-2">
                @foreach($related as $rel)
                    <a href="{{ route('news.show', $rel['slug']) }}" class="media-card">
                        <img src="{{ asset($rel['image']) }}" alt="{{ $rel['title'] }}" loading="lazy" width="1200" height="750">
                        <div class="media-body">
                            <div class="media-meta"><span class="cat">{{ $rel['category'] }}</span><time>{{ $rel['date'] }}</time></div>
                            <h3>{{ $rel['title'] }}</h3>
                            <p>{{ $rel['excerpt'] }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endif
@endsection
