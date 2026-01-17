@extends('layouts.app')

@section('title', 'News')

@section('content')

{{-- ================= PAGE HEADER ================= --}}
<section class="bg-gray-100 py-20">
    <div class="max-w-7xl mx-auto px-6">
        <h1 class="text-4xl font-bold mb-4">News</h1>
        <p class="text-lg text-gray-600 max-w-3xl">
            Latest news, events and announcements from {{ config('app.name') }}.
        </p>
    </div>
</section>

{{-- ================= NEWS LIST ================= --}}
<section class="py-24">
    <div class="max-w-7xl mx-auto px-6">

        @if($posts->count())
            <div class="grid md:grid-cols-3 gap-10">
                @foreach($posts as $post)
                    <article class="group bg-white rounded-xl shadow overflow-hidden">

                        {{-- IMAGE --}}
                        <div class="relative h-52 overflow-hidden">
                            @if($post->image)
                                <img src="{{ asset('storage/'.$post->image) }}"
                                     alt="{{ $post->title }}"
                                     class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            @else
                                <div class="absolute inset-0 bg-gray-300"></div>
                            @endif

                            {{-- GRADIENT --}}
                            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent"></div>

                            {{-- DATE --}}
                            <div class="absolute bottom-0 p-4 text-white text-sm uppercase tracking-wide">
                                {{ optional($post->published_at)->format('d M Y') }}
                            </div>
                        </div>

                        {{-- CONTENT --}}
                        <div class="p-6">
                            <h2 class="text-lg font-semibold mb-3 leading-tight">
                                {{ $post->title }}
                            </h2>

                            <p class="text-gray-600 mb-5 line-clamp-3">
                                {{ $post->excerpt }}
                            </p>

                           <a href="{{ url('/news/'.$post->slug) }}">
                                <span class="text-blue-900 font-medium inline-flex items-center gap-1">
                                    Read more
                                    <span class="transition-transform group-hover:translate-x-1">→</span>
                                </span>
                            </a>
                        </div>

                    </article>
                @endforeach
            </div>

            {{-- PAGINATION --}}
            <div class="mt-16">
                {{ $posts->links() }}
            </div>
        @else
            <p class="text-gray-500 text-lg">
                No news available at the moment.
            </p>
        @endif

    </div>
</section>

@endsection
