<section class="bg-white py-24">
    <div class="max-w-7xl mx-auto px-6">

        <div class="grid md:grid-cols-3 gap-8">

            @foreach($section->data['items'] ?? [] as $item)
                <div class="border rounded-2xl p-10 text-center shadow-sm hover:shadow-md transition">

                    {{-- ICON --}}
                    <div class="w-14 h-14 mx-auto mb-6 flex items-center justify-center rounded-full border-4 border-pink-600 text-pink-600">
                       <x-ui-icon :name="$item['icon']" class="w-7 h-7" />
                    </div>

                    <h3 class="text-xl font-bold mb-3 uppercase">
                        {{ $item['title'] }}
                    </h3>

                    <p class="text-gray-600 mb-6">
                        {{ $item['text'] }}
                    </p>

                    <a href="{{ $item['url'] ?? '#' }}"
                       class="inline-block bg-blue-800 text-white px-6 py-3 rounded-full font-semibold hover:bg-blue-900">
                        {{ $item['title'] }}
                    </a>

                </div>
            @endforeach

        </div>

    </div>
</section>
