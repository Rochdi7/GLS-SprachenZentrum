@extends('frontoffice.layouts.app')

@section('title', $post->title)
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($post->content), 150))

{{-- Posts exist in FR (always) and EN / DE / AR when translated. An untranslated locale shows the
     French text: keep it out of the index and out of the hreflang set. --}}
@php
    $blogLocales = array_values(array_filter(['fr', 'en', 'de', 'ar'], fn ($l) => $l === 'fr' || (filled($post->{'title_'.$l}) && filled($post->{'content_'.$l}))));
@endphp
@section('seo_locales', implode(',', $blogLocales))
@if (! in_array(app()->getLocale(), $blogLocales, true))
    @push('head')
        <meta name="robots" content="noindex,follow">
    @endpush
@endif

@php
    $imageCaption = $post->displayImageText('caption');
    $imageDescription = $post->displayImageText('description');
@endphp
@if (($imageCaption !== '' || $imageDescription !== '') && $post->getFirstMediaUrl('blog_images'))
    @push('seo-schema')
        <script type="application/ld+json">{!! json_encode(array_filter([
            '@'.'context' => 'https://schema.org',
            '@'.'type' => 'ImageObject',
            'contentUrl' => url($post->getFirstMediaUrl('blog_images')),
            'name' => $post->image_alt,
            'caption' => $imageCaption,
            'description' => $imageDescription,
        ]), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
    @endpush
@endif

{{-- Must be inside a push: markup outside a section is printed BEFORE <!doctype html> (quirks mode). --}}
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/frontoffice/blog/blog-details.css') }}?v={{ @filemtime(public_path('assets/css/frontoffice/blog/blog-details.css')) ?: '1' }}">
@endpush

@section('content')
<main class="blog-page">

    {{-- ===============================
         HERO IMAGE WITH CATEGORY BADGE
    =============================== --}}
    <section class="blog-details-hero reveal delay-1">

        <img src="{{ $post->getFirstMediaUrl('blog_images') ?: asset('assets/images/placeholder.webp') }}"
             alt="{{ $post->image_alt }}"
             class="blog-details-hero-img reveal delay-2">

        <div class="blog-details-hero-overlay reveal delay-1"></div>

        <div class="container reveal delay-2">
            <div class="blog-details-hero-content reveal delay-3">

                <div class="blog-hero-badge mb-3 reveal delay-1">
                    {{ $post->category->name ?? '' }}
                </div>

                <h1 class="blog-details-title fade-blur-title reveal delay-2">
                    {{ $post->title }}
                </h1>

                <div class="blog-details-meta reveal delay-3">
                    <span>⏱ {{ $post->reading_time }} {{ __('blog.featured.meta_read') }}</span>
                    <span class="dot">•</span>
                    <span>{{ optional($post->updated_at ?? $post->created_at)->translatedFormat('d M Y') }}</span>
                </div>

            </div>
        </div>
    </section>

    {{-- ===============================
         BREADCRUMB
    =============================== --}}
    <section class="blog-breadcrumb-section py-3 reveal delay-1">
        <div class="container reveal delay-2">
            <nav class="breadcrumb reveal delay-3">
                <a href="{{ url('/') }}">{{ __('blog.breadcrumb.home') }}</a>
                <span class="sep">›</span>

                <a href="{{ route('blog.index') }}">{{ __('blog.breadcrumb.blog') }}</a>
                <span class="sep">›</span>

                <span class="current">{{ $post->title }}</span>
            </nav>
        </div>
    </section>

    {{-- ===============================
         ARTICLE CONTENT
    =============================== --}}
    {{-- No .reveal on the article wrappers: they are many screens tall on a phone. --}}
    <section class="section blog-details-content-section">
        <div class="container">
            @if ($imageCaption !== '')
                <p class="blog-image-caption">{{ $imageCaption }}</p>
            @endif
            <div class="blog-details-content">

                {!! \App\Support\HtmlSanitizer::richText($post->content) !!}

                <div class="blog-share mt-5 reveal delay-1">
                    <p class="fw-bold mb-2 reveal delay-1">{{ __('blog.details.share') }}</p>
                    <div class="d-flex gap-3 reveal delay-2">

                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(Request::url()) }}"
                           target="_blank"
                           class="social-icon reveal delay-1">
                            <i class="bi bi-facebook"></i>
                        </a>

                        <a href="https://twitter.com/intent/tweet?url={{ urlencode(Request::url()) }}"
                           target="_blank"
                           class="social-icon reveal delay-2">
                            <i class="bi bi-twitter-x"></i>
                        </a>

                        <a href="https://api.whatsapp.com/send?text={{ urlencode(Request::url()) }}"
                           target="_blank"
                           class="social-icon reveal delay-3">
                            <i class="bi bi-whatsapp"></i>
                        </a>

                        <a href="#"
                           onclick="navigator.clipboard.writeText('{{ Request::url() }}'); return false;"
                           class="social-icon reveal delay-1">
                            <i class="bi bi-link-45deg"></i>
                        </a>

                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- ===============================
         RELATED POSTS
    =============================== --}}
    @if($relatedPosts->count() > 0)
    <section class="section blog-related-section reveal delay-1">
        <div class="container reveal delay-2">

            <h2 class="h-section-subtitle mb-4 fade-blur-title reveal delay-1">
                {{ __('blog.details.related') }}
            </h2>

            <div class="row g-4 reveal delay-3">

                @foreach($relatedPosts as $r)
                    <div class="col-md-6 col-lg-4 reveal delay-1">
                        <article class="blog-card reveal delay-2">

                            <div class="blog-card-image-wrapper reveal delay-1">
                                <a href="{{ route('blog.show', $r->url_slug) }}">
                                    <img src="{{ $r->getFirstMediaUrl('blog_images') ?: asset('assets/images/placeholder.webp') }}"
                                         class="blog-card-image reveal delay-2"
                                         alt="{{ $r->image_alt }}">
                                </a>

                                <div class="blog-card-category reveal delay-3">
                                    {{ $r->category->name ?? '' }}
                                </div>
                            </div>

                            <div class="blog-card-body reveal delay-2">
                                <h3 class="blog-card-title fade-blur-title reveal delay-1">
                                    <a href="{{ route('blog.show', $r->url_slug) }}">
                                        {{ $r->title }}
                                    </a>
                                </h3>

                                <p class="blog-card-excerpt reveal delay-2">
                                    {{ \Illuminate\Support\Str::words(strip_tags($r->content), 20) }}
                                </p>
                            </div>

                        </article>
                    </div>
                @endforeach

            </div>

        </div>
    </section>
    @endif

</main>
@endsection
