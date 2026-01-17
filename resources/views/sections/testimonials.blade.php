@php
    use Illuminate\Support\Facades\Storage;
@endphp

<section class="bg-gradient-to-b from-gray-50 to-white py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- HEADER --}}
        <div class="mb-16 max-w-3xl text-center mx-auto">
            <span class="inline-block px-4 py-2 bg-purple-100 text-purple-700 rounded-full text-sm font-semibold mb-4">
                Testimonials
            </span>
            <h2 class="text-4xl md:text-5xl font-bold mb-6 bg-gradient-to-r from-purple-700 to-blue-600 bg-clip-text text-transparent">
                {{ $section->title }}
            </h2>
            <p class="text-xl text-gray-600 leading-relaxed">
                {{ $section->data['description'] ?? '' }}
            </p>
        </div>

        {{-- SLIDER CONTAINER --}}
        <div class="relative overflow-hidden">

            {{-- SLIDES --}}
            <div id="testimonialSlider"
                 class="flex transition-transform duration-700 ease-[cubic-bezier(0.34,1.56,0.64,1)]">

                @foreach($section->data['items'] ?? [] as $item)
                    <div class="min-w-full px-2 md:px-4">
                        <div class="group relative bg-white rounded-3xl overflow-hidden shadow-2xl hover:shadow-3xl transition-all duration-500 hover:-translate-y-2">

                            {{-- GRADIENT OVERLAY --}}
                            <div class="absolute inset-0 bg-gradient-to-br from-purple-600/20 to-blue-500/10 opacity-0 group-hover:opacity-100 transition-opacity duration-500 z-10"></div>

                            {{-- IMAGE --}}
                            @if(!empty($item['image']))
                                <div class="relative h-[480px] overflow-hidden">
                                    <img src="{{ Storage::url($item['image']) }}"
                                         alt="{{ $item['title'] ?? 'Testimonial' }}"
                                         class="absolute inset-0 w-full h-full object-cover transition-all duration-700 group-hover:scale-110 group-hover:brightness-110">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/30 via-transparent to-transparent"></div>
                                </div>
                            @endif

                            {{-- CONTENT --}}
                            <div class="relative p-8 md:p-12 text-white bg-gradient-to-br from-purple-900 via-purple-800 to-blue-900 z-20">

                                {{-- QUOTE ICON --}}
                                <div class="absolute -top-8 left-10 w-16 h-16 bg-yellow-400 rounded-2xl flex items-center justify-center transform -rotate-6 shadow-lg">
                                    <svg class="w-8 h-8 text-purple-900" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/>
                                    </svg>
                                </div>

                                <div class="mt-8">
                                    <h3 class="text-2xl md:text-3xl font-bold mb-5 text-yellow-300 leading-tight">
                                        {{ $item['title'] ?? '' }}
                                    </h3>

                                    <p class="text-lg md:text-xl mb-8 leading-relaxed text-gray-100 opacity-90">
                                        “{{ $item['text'] ?? '' }}”
                                    </p>

                                    @if(!empty($item['url']))
                                        <div class="flex items-center gap-3 pt-6 border-t border-white/20">
                                            <svg class="w-5 h-5 text-yellow-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                            </svg>
                                            <a href="{{ $item['url'] }}" 
                                               target="_blank" 
                                               class="text-yellow-300 hover:text-white transition-colors duration-300 font-medium text-base">
                                                {{ $item['url'] }}
                                            </a>
                                        </div>
                                    @endif
                                </div>

                            </div>

                        </div>
                    </div>
                @endforeach

            </div>

            {{-- NAVIGATION ARROWS --}}
            @if(!empty($section->data['items']) && count($section->data['items']) > 1)
                <div class="flex justify-between items-center absolute top-1/2 -translate-y-1/2 left-0 right-0 z-30 px-2">
                    <button onclick="prevTestimonialSlide()" 
                            class="w-12 h-12 bg-white/90 hover:bg-white rounded-full flex items-center justify-center shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-x-1 group">
                        <svg class="w-6 h-6 text-purple-700 group-hover:text-purple-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </button>
                    
                    <button onclick="nextTestimonialSlide()" 
                            class="w-12 h-12 bg-white/90 hover:bg-white rounded-full flex items-center justify-center shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:translate-x-1 group">
                        <svg class="w-6 h-6 text-purple-700 group-hover:text-purple-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>
                </div>
            @endif

            {{-- DOT NAVIGATION --}}
            @if(!empty($section->data['items']) && count($section->data['items']) > 1)
                <div class="flex justify-center gap-3 mt-10">
                    @foreach($section->data['items'] as $index => $item)
                        <button
                            onclick="goToTestimonialSlide({{ $index }})"
                            class="w-10 h-3 rounded-full bg-gray-300 hover:bg-gray-400 transition-all duration-300 overflow-hidden group"
                            aria-label="Testimonial {{ $index + 1 }}">
                            <span id="dotProgress{{ $index }}" 
                                  class="block h-full bg-gradient-to-r from-purple-600 to-blue-500 transform -translate-x-full transition-transform duration-300 ease-out">
                            </span>
                        </button>
                    @endforeach
                </div>
            @endif

        </div>

    </div>
</section>

{{-- ENHANCED SLIDER SCRIPT --}}
<script>
    let testimonialIndex = 0;
    let testimonialInterval;
    const totalSlides = {{ count($section->data['items'] ?? []) }};
    const autoSlideDuration = 5000;

    function goToTestimonialSlide(index) {
        testimonialIndex = index;
        updateSlider();
        resetAutoSlide();
    }

    function nextTestimonialSlide() {
        testimonialIndex = (testimonialIndex + 1) % totalSlides;
        updateSlider();
        resetAutoSlide();
    }

    function prevTestimonialSlide() {
        testimonialIndex = (testimonialIndex - 1 + totalSlides) % totalSlides;
        updateSlider();
        resetAutoSlide();
    }

    function updateSlider() {
        const slider = document.getElementById('testimonialSlider');
        slider.style.transform = `translateX(-${testimonialIndex * 100}%)`;
        
        // Update dot progress indicators
        document.querySelectorAll('[id^="dotProgress"]').forEach((dot, index) => {
            if (index === testimonialIndex) {
                dot.classList.remove('-translate-x-full');
            } else {
                dot.classList.add('-translate-x-full');
            }
        });
    }

    function resetAutoSlide() {
        if (totalSlides <= 1) return;
        
        clearInterval(testimonialInterval);
        startAutoSlide();
    }

    function startAutoSlide() {
        if (totalSlides <= 1) return;
        
        testimonialInterval = setInterval(() => {
            nextTestimonialSlide();
        }, autoSlideDuration);
    }

    // Initialize
    document.addEventListener('DOMContentLoaded', () => {
        updateSlider();
        if (totalSlides > 1) {
            startAutoSlide();
        }
    });

    // Pause auto-slide on hover
    document.getElementById('testimonialSlider')?.addEventListener('mouseenter', () => {
        clearInterval(testimonialInterval);
    });

    document.getElementById('testimonialSlider')?.addEventListener('mouseleave', () => {
        if (totalSlides > 1) {
            startAutoSlide();
        }
    });
</script>