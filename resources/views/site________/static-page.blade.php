@extends('layouts.site.master')
@section('title_seo', @$static_page->title_seo ?? $static_page->title)
@section('description_seo', $static_page->description_seo)
@section('menu-mobile')
    @include('layouts.site.blocks.menu-mobile-home')
@endsection
@section('content')
<div class="container mt-3 px-sm-2">
    <nav aria-label="breadcrumb" class="text-dark w-100 overflow-x-auto px-sm-1">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">خانه</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $static_page->title }}</li>
        </ol>
    </nav>
</div>
    <div class="container">
        <div class="rounded-3">
            <h1 class="article-title fs-3 mt-2">{{ @$static_page->title }}</h1>
            <div class="article-content description">
            {!! $static_page->description !!}</div>
        </div>

    </div>
@endsection
@section('footer-site')
    @include('layouts.site.blocks.footer')
    @include('layouts.site.blocks.bottom-mobile-sidebar')
@endsection
@section('script')
<script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "WebPage",
      "name": "{{ @$static_page->title_seo ?? $static_page->title }}",
      "description": "{{ $static_page->description_seo }}",
      "url": "{{ url()->current() }}"
    }
    </script>
@endsection
