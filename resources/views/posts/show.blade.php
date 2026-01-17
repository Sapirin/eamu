@extends('layouts.app')

@section('title', $post->title)

@section('content')

{{-- ================= HERO ================= --}}
<section class="relative text-white">

    @if($post->image)
        <img src="{{ asset('storage/'.$post->image) }}"
             alt="{{ $post->title }}"
             class="absolute inset-0 w-full h-full object-cover">
    @endif

    {{-- Gradient overlay --}}
    <div class="absolute inset-0 bg-gradient-to-r from-blue-950/95 via-blue-900/80 to-blue-800/60"></div>

    <div class="relative max-w-7xl mx-auto px-6 py-28">

        <p class="text-sm uppercase tracking-wide mb-4 opacity-90">
            {{ ucfirst($post->type ?? 'News') }}
            · {{ optional($post->published_at)->format('d M Y') }}
        </p>

        <h1 class="text-4xl md:text-5xl font-bold max-w-4xl leading-tight">
            {{ $post->title }}
        </h1>

    </div>
</section>

{{-- ================= ARTICLE ================= --}}
<section class="py-24">
    <div class="max-w-3xl mx-auto px-6">

        {{-- Excerpt --}}
        @if($post->excerpt)
            <p class="text-xl text-gray-600 mb-10 leading-relaxed">
                {{ $post->excerpt }}
            </p>
        @endif

        {{-- Content --}}
        <div class="prose prose-lg max-w-none">
            {!! $post->content !!}
        </div>

    </div>
</section>

{{-- ================= BACK LINK ================= --}}
<section class="pb-24">
    <div class="max-w-3xl mx-auto px-6">
        <a href="/news"
           class="text-blue-900 font-medium inline-flex items-center gap-1">
            ← Back to news
        </a>
    </div>
</section>

@endsection
