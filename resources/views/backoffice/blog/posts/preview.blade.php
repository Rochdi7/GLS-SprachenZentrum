<!doctype html>
<html lang="{{ $locale }}" dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <base href="{{ url('/') }}/" target="_blank">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/frontoffice/site.bundle.css') }}">
    @if ($locale === 'ar')
        <link rel="stylesheet" href="{{ asset('assets/css/rtl.css') }}">
    @endif
    <link rel="stylesheet" href="{{ asset('assets/css/frontoffice/blog/blog-details.css') }}">
</head>
<body style="background:#fff;padding:24px 16px">
    <div class="blog-details-content">
        @if ($title !== '')
            <h1 style="font-size:2rem;font-weight:700;color:#1c1c1a;margin-bottom:1em">{{ $title }}</h1>
        @endif
        {!! $html !!}
    </div>
</body>
</html>
