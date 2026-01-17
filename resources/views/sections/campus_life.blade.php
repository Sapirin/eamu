<section class="bg-[#f3f1eb] py-24">
    <div class="max-w-7xl mx-auto px-6">

        {{-- Header --}}
        <div class="mb-12 max-w-3xl">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">
                {{ $section->title }}
            </h2>

            <p class="text-lg text-gray-700">
                {{ $section->data['description'] ?? '' }}
            </p>
        </div>

        {{-- Cards --}}
        <div class="grid md:grid-cols-3 gap-8">

            @foreach($section->data['items'] ?? [] as $item)
                <a href="{{ $item['url'] ?? '#' }}"
                   class="group bg-purple-900 rounded-2xl overflow-hidden shadow-lg">

                    {{-- IMAGE --}}
                    <div class="relative h-56">
                        <img src="{{ asset('storage/'.$item['image']) }}"
                             alt="{{ $item['title'] }}"
                             class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                    </div>

                    {{-- CONTENT --}}
                    <div class="p-6 text-white relative">

                        <h3 class="text-xl font-semibold mb-3 text-yellow-400">
                            {{ $item['title'] }}
                        </h3>

                        <p class="text-white/90 mb-6">
                            {{ $item['text'] }}
                        </p>

                        <span class="inline-flex items-center text-yellow-400 font-semibold">
                            Explore
                            <span class="ml-2 transition-transform group-hover:translate-x-1">→</span>
                        </span>
                    </div>

                </a>
            @endforeach

        </div>

    </div>
</section>
