@if($section->type === 'partners' && !empty($section->data['partners']))
<section class="py-24 bg-gradient-to-b from-white to-purple-50/30 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Section Header --}}
        <div class="text-center mb-16">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-gradient-to-r from-purple-100 to-pink-100 text-purple-800 font-semibold text-sm mb-4">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                </svg>
                Our Partners
            </div>

            <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 mb-4">
                {{ $section->title ?? 'Trusted Partners' }}
            </h2>

            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                {{ $section->data['description'] ?? 'Collaborating with leading universities and industry leaders worldwide.' }}
            </p>
        </div>

        {{-- ===== Carousel ===== --}}
        <div class="relative">
            <div id="partnerTrack" class="flex items-center justify-center gap-10 transition-transform duration-700 ease-in-out">

                @foreach($section->data['partners'] as $partner)
                    <div class="partner-card text-center bg-white rounded-2xl shadow-lg p-8 transition-all duration-500">

                        <img src="{{ asset('storage/'.$partner['logo']) }}"
                             alt="{{ $partner['name'] }}"
                             class="h-16 mx-auto mb-5 object-contain">

                        <h3 class="text-lg font-semibold text-gray-900">
                            {{ $partner['name'] }}
                        </h3>

                        <p class="text-sm text-gray-600 mt-2 line-clamp-2">
                            {{ $partner['description'] ?? '' }}
                        </p>

                        @if(!empty($partner['url']))
                            <a href="{{ $partner['url'] }}"
                               target="_blank"
                               class="inline-block mt-3 text-purple-600 font-medium hover:underline">
                                Visit website →
                            </a>
                        @endif
                    </div>
                @endforeach

            </div>
        </div>

    </div>
</section>

{{-- ===== STYLES ===== --}}
<style>
.partner-card{
    width:260px;
    transform:scale(.8);
    opacity:.6;
}
.partner-card.active{
    transform:scale(1.15);
    opacity:1;
    z-index:10;
}
</style>

{{-- ===== SCRIPT ===== --}}
<script>
document.addEventListener('DOMContentLoaded', () => {

    const track = document.getElementById('partnerTrack');
    if(!track) return;

    const cards = track.querySelectorAll('.partner-card');
    let index = 0;

    function update(){
        cards.forEach((c,i)=>{
            c.classList.toggle('active', i === index);
        });

        const cardWidth = cards[0].offsetWidth + 40; // gap
        const centerOffset = (cards.length / 2 - index) * cardWidth;

        track.style.transform = `translateX(${centerOffset}px)`;
    }

    function next(){
        index = (index + 1) % cards.length;
        update();
    }

    update();
    setInterval(next, 3500); // change every 3.5s
});
</script>
@endif
