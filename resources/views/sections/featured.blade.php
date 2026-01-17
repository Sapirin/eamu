<section class="bg-gray-50 py-20">
    <div class="max-w-6xl mx-auto px-6">
        <h2 class="text-2xl font-semibold mb-10 text-center">
            {{ $section->title }}
        </h2>

        <div class="grid md:grid-cols-3 gap-8">
            @foreach($section->data['items'] ?? [] as $item)
                <div class="bg-white rounded shadow p-6">
                    <h3 class="font-semibold mb-2">
                        {{ $item['title'] ?? '' }}
                    </h3>
                    <p class="text-gray-600 mb-4">
                        {{ $item['text'] ?? '' }}
                    </p>
                    @if(!empty($item['url']))
                        <a href="{{ $item['url'] }}"
                           class="text-blue-900 font-medium">
                            Learn more →
                        </a>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>
