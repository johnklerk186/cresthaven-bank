@extends('layouts.site')

@section('title', __('News & Updates').' · '.config('app.name'))

@section('content')
<section class="page-hero" style="background-image: url('{{ asset('images/news/rates.jpg') }}');">
    <div class="site-container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">{{ __('Home') }}</a><span>/</span><span>{{ __('News') }}</span>
        </nav>
        <h1>{{ __('Financial Insights & Fund Updates') }}</h1>
        <p style="color: rgba(255,255,255,0.8); max-width: 620px; margin-top: 10px;">
            {{ __('Market analysis, product launches, and financial planning guides from the') }} {{ config('app.name') }} {{ __('team.') }}
        </p>
    </div>
</section>

<section class="section">
    <div class="site-container">
        <div class="section-head">
            <span class="eyebrow">{{ __('Latest News') }}</span>
            <h2>{{ __('News and insights.') }}</h2>
            <span class="accent-bar"></span>
        </div>

        <div class="lgrid grid-3">
            @foreach($articles as $article)
                <a href="{{ route('news.show', $article['slug']) }}" class="media-card">
                    <img src="{{ asset($article['image']) }}" alt="{{ $article['title'] }}" loading="lazy" width="1200" height="750">
                    <div class="media-body">
                        <div class="media-meta"><span class="cat">{{ $article['category'] }}</span><time>{{ $article['date'] }}</time></div>
                        <h3>{{ $article['title'] }}</h3>
                        <p>{{ $article['excerpt'] }}</p>
                        <span class="card-link">{{ __('Read Article') }} <i class="fas fa-arrow-right"></i></span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
