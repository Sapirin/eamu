@php
    $posts = \App\Models\Post::whereNotNull('published_at')
        ->orderByDesc('published_at')
        ->limit(3)
        ->get();
@endphp

<section class="py-24 bg-gradient-to-b from-white to-purple-50/30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Section Header --}}
        <div class="text-center mb-16">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-gradient-to-r from-purple-100 to-pink-100 text-purple-800 font-semibold text-sm mb-4">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M2 5a2 2 0 012-2h8a2 2 0 012 2v10a2 2 0 002 2H4a2 2 0 01-2-2V5zm3 1h6v4H5V6zm6 6H5v2h6v-2z" clip-rule="evenodd"/>
                    <path d="M15 7h1a2 2 0 012 2v5.5a1.5 1.5 0 01-3 0V7z"/>
                </svg>
                Latest Updates
            </div>
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 mb-4">
                {{ $section->title ?? 'University News & Insights' }}
            </h2>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                {{ $section->data['subtitle'] ?? 'Stay informed with the latest announcements, research breakthroughs, and campus stories' }}
            </p>
        </div>

        {{-- News Grid --}}
        @if($posts->count())
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
                @foreach($posts as $post)
                    <article class="group relative bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 overflow-hidden border border-gray-100 hover:border-purple-200">
                        {{-- Type Badge --}}
                        <div class="absolute top-4 left-4 z-10">
                            @if($post->type === 'event')
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-gradient-to-r from-blue-500 to-blue-600 text-white backdrop-blur-sm">
                                    <svg class="w-3 h-3 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                                    </svg>
                                    Event
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-gradient-to-r from-purple-500 to-pink-500 text-white backdrop-blur-sm">
                                    News
                                </span>
                            @endif
                        </div>

                        {{-- Image Container --}}
                        <div class="relative h-64 overflow-hidden">
                            @if($post->image)
                                <img src="{{ asset('storage/'.$post->image) }}"
                                     alt="{{ $post->title }}"
                                     class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                            @else
                                {{-- Gradient Fallback based on type --}}
                                @if($post->type === 'event')
                                    <div class="absolute inset-0 bg-gradient-to-br from-blue-500 via-blue-400 to-blue-600"></div>
                                @else
                                    <div class="absolute inset-0 bg-gradient-to-br from-purple-500 via-pink-500 to-purple-600"></div>
                                @endif
                                <div class="absolute inset-0 flex items-center justify-center">
                                    @if($post->type === 'event')
                                        <svg class="w-16 h-16 text-white opacity-50" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                                        </svg>
                                    @else
                                        <svg class="w-16 h-16 text-white opacity-50" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"/>
                                        </svg>
                                    @endif
                                </div>
                            @endif
                            
                            {{-- Gradient Overlay --}}
                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent opacity-70"></div>
                            
                            {{-- Date Badge --}}
                            <div class="absolute top-4 right-4">
                                <div class="text-center bg-white/20 backdrop-blur-sm rounded-xl p-2 border border-white/30">
                                    <div class="text-white font-bold text-lg leading-none">
                                        {{ optional($post->published_at)->format('d') }}
                                    </div>
                                    <div class="text-white text-xs uppercase tracking-wide">
                                        {{ optional($post->published_at)->format('M') }}
                                    </div>
                                </div>
                            </div>
                            
                            {{-- Title Overlay --}}
                            <div class="absolute bottom-0 left-0 right-0 p-6">
                                <h3 class="text-xl font-bold text-white mb-2 line-clamp-2">
                                    {{ $post->title }}
                                </h3>
                                <div class="flex items-center gap-2 text-sm text-white/90">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                    </svg>
                                    <span>{{ $post->author->name ?? 'University News' }}</span>
                                </div>
                            </div>
                        </div>

                        {{-- Card Body --}}
                        <div class="p-6">
                            <p class="text-gray-600 mb-6 line-clamp-3 min-h-[72px]">
                                {{ $post->excerpt ?? 'Read the latest updates from our university community.' }}
                            </p>
                            
                            {{-- Tags/Metadata --}}
                            <div class="flex flex-wrap gap-2 mb-6">
                                @if($post->tags && $post->tags->count() > 0)
                                    @foreach($post->tags->take(2) as $tag)
                                        <span class="px-3 py-1 rounded-full text-xs font-medium bg-purple-50 text-purple-700">
                                            {{ $tag->name }}
                                        </span>
                                    @endforeach
                                @endif
                                <span class="px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                                    {{ $post->read_time ?? '3 min read' }}
                                </span>
                            </div>

                            {{-- CTA Button based on type --}}
                            @if($post->type === 'event')
                                <a href="{{ url('/news/'.$post->slug) }}"
                                   class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-gradient-to-r from-blue-500 to-blue-600 text-white font-semibold hover:from-blue-600 hover:to-blue-700 transition-all duration-300 transform hover:-translate-y-1 group-hover:shadow-lg">
                                    View Event Details
                                    <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                    </svg>
                                </a>
                            @else
                                <a href="{{ url('/news/'.$post->slug) }}"
                                   class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-gradient-to-r from-purple-500 to-pink-500 text-white font-semibold hover:from-purple-600 hover:to-pink-600 transition-all duration-300 transform hover:-translate-y-1 group-hover:shadow-lg">
                                    Read Article
                                    <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                    </svg>
                                </a>
                            @endif
                        </div>

                        {{-- Hover Effect Border --}}
                        @if($post->type === 'event')
                            <div class="absolute inset-0 border-2 border-transparent group-hover:border-blue-300 rounded-2xl transition-all duration-500 pointer-events-none"></div>
                        @else
                            <div class="absolute inset-0 border-2 border-transparent group-hover:border-purple-300 rounded-2xl transition-all duration-500 pointer-events-none"></div>
                        @endif
                    </article>
                @endforeach
            </div>
        @else
            {{-- Empty State --}}
            <div class="text-center py-16">
                <div class="w-24 h-24 mx-auto mb-6 rounded-full bg-gradient-to-r from-purple-100 to-pink-100 flex items-center justify-center">
                    <svg class="w-12 h-12 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">No News Available</h3>
                <p class="text-gray-600 max-w-md mx-auto mb-6">
                    Stay tuned for exciting updates and announcements from our university community.
                </p>
                <a href="/news"
                   class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-gradient-to-r from-purple-500 to-pink-500 text-white font-semibold hover:from-purple-600 hover:to-pink-600 transition-all duration-300">
                    Browse All News
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </a>
            </div>
        @endif

        {{-- View All CTA --}}
        @if($posts->count())
            <div class="text-center pt-8">
                <a href="/news"
                   class="inline-flex items-center gap-2 px-8 py-4 rounded-full bg-gradient-to-r from-purple-100 to-pink-100 text-purple-900 font-semibold hover:from-purple-200 hover:to-pink-200 transition-all duration-300 transform hover:-translate-y-1 hover:shadow-lg group">
                    View All News & Events
                    <svg class="w-5 h-5 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </a>
                <p class="text-gray-500 text-sm mt-4">
                    Stay updated with {{ \App\Models\Post::whereNotNull('published_at')->count() ?? 0 }}+ news articles and events
                </p>
            </div>
        @endif
    </div>

    {{-- Background Decorative Elements --}}
    <div class="absolute left-0 right-0 -bottom-20 h-40 bg-gradient-to-t from-white to-transparent pointer-events-none"></div>
</section>