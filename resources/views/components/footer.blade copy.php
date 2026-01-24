<footer class="bg-[var(--color-brand-purple-900)] text-white mt-20">
    <div class="max-w-7xl mx-auto px-6 py-12 grid md:grid-cols-3 gap-8">

        {{-- About --}}
        <div>
            <h3 class="font-semibold text-white mb-4">
                {{ config('app.name') }}
            </h3>
            <p class="text-sm text-white/90">
                A world-class university committed to teaching,
                research and innovation.
            </p>
        </div>

        {{-- Footer Navigation --}}
        <div>
            <h4 class="font-semibold text-white mb-4">
                Quick links
            </h4>

            @if($footerMenu && $footerMenu->items->count())
                <ul class="space-y-2">
                    @foreach($footerMenu->items as $item)
                        <li>
                            <a
                                href="{{ $item->url }}"
                                class="text-white/90 hover:text-white transition"
                            >
                                {{ $item->title }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-sm text-white/70">
                    Footer links coming soon.
                </p>
            @endif
        </div>

        {{-- Contact --}}
        <div>
            <h4 class="font-semibold text-white mb-4">
                Contact
            </h4>
            <p class="text-sm text-white/90">
                Email: info@university.edu<br>
                Phone: +855 xxx xxx xxx
            </p>
        </div>

    </div>

    <div class="border-t border-white/20 text-center text-sm py-4 text-white/80">
        © {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
    </div>
</footer>
