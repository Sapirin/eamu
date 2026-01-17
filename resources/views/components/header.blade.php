<div
    x-data="mobileNav()"
    x-init="init()"
    @keydown.escape.window="close()"
>

<header
    :class="{ 'shadow-2xl bg-[var(--color-brand-purple-900)]/95 backdrop-blur-md border-b border-white/10': scrolled }"
    class="fixed top-0 inset-x-0 z-40 bg-gradient-to-b from-[var(--color-brand-purple-900)] via-[var(--color-brand-purple-900)] to-[var(--color-brand-purple-900)] transition-all duration-500"
>
    {{-- TOP BAR --}}
    <div class="hidden md:block bg-gradient-to-r from-[var(--color-brand-purple-950)] to-[var(--color-brand-purple-900)] text-white text-sm">
        <div class="max-w-7xl mx-auto px-6 py-2 flex items-center justify-between">
            <div class="flex items-center gap-1 text-white/80">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                </svg>
                <span>123 University Drive, Academic City</span>
            </div>
            <div class="flex gap-6">
                @foreach($utilityMenu?->items ?? [] as $item)
                    <a
                        href="{{ $item->url }}"
                        class="text-white/90 hover:text-white transition-all duration-300 hover:scale-105 inline-flex items-center gap-1 group"
                    >
                        {{ $item->title }}
                        <svg class="w-3 h-3 opacity-0 group-hover:opacity-100 transition-all duration-300 transform group-hover:translate-x-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L12.586 11H5a1 1 0 110-2h7.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
                        </svg>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    {{-- MAIN NAV --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex items-center gap-6">
        {{-- LOGO --}}
        <a href="/" class="shrink-0 group">
            <div class="relative">
                <img src="{{ asset('images/EAMU.png') }}" class="h-12 md:h-16 transition-all duration-500 group-hover:scale-105" alt="University Logo">
                <div class="absolute -inset-2 bg-gradient-to-r from-pink-500/0 via-purple-500/0 to-blue-500/0 group-hover:from-pink-500/10 group-hover:via-purple-500/10 group-hover:to-blue-500/10 rounded-lg blur-xl transition-all duration-500 pointer-events-none"></div>
            </div>
        </a>

        {{-- DESKTOP NAV --}}
        <nav class="ml-auto hidden lg:flex items-center gap-2">
            @foreach($mainMenu->items ?? [] as $item)
                <a
                    href="{{ $item->url }}"
                    class="relative px-4 py-2 font-semibold uppercase text-white/90 hover:text-white transition-all duration-300 group"
                >
                    {{ $item->title }}
                    <span class="absolute bottom-0 left-1/2 w-0 h-0.5 bg-gradient-to-r from-yellow-400 to-pink-400 group-hover:w-4/5 group-hover:left-[10%] transition-all duration-300"></span>
                    <span class="absolute -bottom-1 left-1/2 transform -translate-x-1/2 w-1 h-1 bg-yellow-400 rounded-full opacity-0 group-hover:opacity-100 transition-all duration-300"></span>
                </a>
            @endforeach
            
            {{-- CTA BUTTON --}}
            <a href="/apply" class="ml-4 px-6 py-2.5 rounded-full bg-gradient-to-r from-yellow-400 to-yellow-500 text-purple-900 font-semibold hover:from-yellow-300 hover:to-yellow-400 transition-all duration-300 transform hover:-translate-y-0.5 hover:shadow-lg hover:shadow-yellow-500/25">
                Apply Now
            </a>
        </nav>

        {{-- MOBILE BUTTON --}}
        <button
            @click="toggle()"
            class="ml-auto lg:hidden p-2.5 rounded-xl bg-white/5 hover:bg-white/10 transition-all duration-300 group"
            aria-label="Toggle menu"
        >
            <div class="relative w-6 h-6">
                <span :class="open ? 'rotate-45 translate-y-1' : '-translate-y-1.5'" 
                      class="absolute left-0 w-full h-0.5 bg-white rounded-full transition-all duration-300"></span>
                <span :class="open ? 'opacity-0' : 'opacity-100'" 
                      class="absolute left-0 top-1/2 -translate-y-1/2 w-full h-0.5 bg-white rounded-full transition-all duration-300"></span>
                <span :class="open ? '-rotate-45 -translate-y-1' : 'translate-y-1.5'" 
                      class="absolute left-0 w-full h-0.5 bg-white rounded-full transition-all duration-300"></span>
            </div>
        </button>
    </div>
</header>

{{-- OVERLAY --}}
<div
    x-show="open"
    x-cloak
    x-transition:enter="transition-opacity duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition-opacity duration-300"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    @click="close()"
    class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm lg:hidden"
></div>

{{-- DRAWER --}}
<aside
    x-show="open"
    x-cloak
    @click.stop
    x-transition:enter="transition-transform duration-300"
    x-transition:enter-start="-translate-x-full"
    x-transition:enter-end="translate-x-0"
    x-transition:leave="transition-transform duration-300"
    x-transition:leave-start="translate-x-0"
    x-transition:leave-end="-translate-x-full"

    @touchstart.passive="startSwipe($event)"
    @touchmove.passive="moveSwipe($event)"
    @touchend="endSwipe()"

    :style="drawerStyle"
    class="fixed inset-y-0 left-0 z-60 w-4/5 max-w-sm
           bg-gradient-to-b from-[var(--color-brand-purple-900)] to-[var(--color-brand-purple-800)]
           shadow-2xl lg:hidden
           transition-transform duration-300 will-change-transform touch-pan-y
           border-r border-white/10"
>
    {{-- DRAWER HEADER --}}
    <div class="p-6 border-b border-white/10">
        <div class="flex items-center justify-between mb-8">
            <a href="/" class="group" @click="close()">
                <img src="{{ asset('images/EAMU.png') }}" class="h-12 transition-transform duration-300 group-hover:scale-105" alt="University Logo">
            </a>
            <button @click="close()" class="p-2 rounded-lg hover:bg-white/10 transition-all duration-300">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        
        {{-- QUICK ACTIONS --}}
        <div class="grid grid-cols-2 gap-3 mb-6">
            <a href="/apply" class="px-4 py-2.5 rounded-lg bg-gradient-to-r from-yellow-400 to-yellow-500 text-purple-900 font-semibold text-center hover:from-yellow-300 hover:to-yellow-400 transition-all duration-300 transform hover:-translate-y-0.5">
                Apply
            </a>
            <a href="/courses" class="px-4 py-2.5 rounded-lg bg-white/10 text-white font-semibold text-center hover:bg-white/20 transition-all duration-300 transform hover:-translate-y-0.5">
                Courses
            </a>
        </div>
    </div>

    {{-- DRAWER CONTENT --}}
    <div class="p-6 overflow-y-auto h-[calc(100vh-200px)]">
        <nav class="space-y-1">
            @foreach($mainMenu->items ?? [] as $item)
                <a
                    href="{{ $item->url }}"
                    @click="close()"
                    class="flex items-center justify-between p-4 rounded-xl text-white/90 hover:text-white hover:bg-white/10 transition-all duration-300 group"
                >
                    <span class="font-semibold uppercase">{{ $item->title }}</span>
                    <svg class="w-4 h-4 opacity-0 group-hover:opacity-100 transition-all duration-300 transform group-hover:translate-x-1" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L12.586 11H5a1 1 0 110-2h7.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
                    </svg>
                </a>
            @endforeach
        </nav>

        {{-- UTILITY LINKS --}}
        <div class="mt-8 pt-6 border-t border-white/10">
            <h4 class="text-xs uppercase tracking-wider text-white/50 font-semibold mb-4">Quick Links</h4>
            <div class="space-y-2">
                @foreach($utilityMenu?->items ?? [] as $item)
                    <a
                        href="{{ $item->url }}"
                        @click="close()"
                        class="flex items-center gap-2 px-4 py-2 text-white/80 hover:text-white transition-all duration-300 group"
                    >
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L12.586 11H5a1 1 0 110-2h7.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
                        </svg>
                        <span class="text-sm">{{ $item->title }}</span>
                    </a>
                @endforeach
            </div>
        </div>

        {{-- CONTACT INFO --}}
        <div class="mt-8 p-4 rounded-xl bg-white/5 border border-white/10">
            <h4 class="text-xs uppercase tracking-wider text-white/50 font-semibold mb-3">Contact</h4>
            <div class="space-y-2">
                <div class="flex items-center gap-2 text-sm text-white/80">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                    </svg>
                    <span>123 University Drive</span>
                </div>
                <div class="flex items-center gap-2 text-sm text-white/80">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M2 3.5A1.5 1.5 0 013.5 2h1.148a1.5 1.5 0 011.465 1.175l.716 3.223a1.5 1.5 0 01-1.052 1.767l-.933.267c-.41.117-.643.555-.48.95a11.542 11.542 0 006.254 6.254c.395.163.833-.07.95-.48l.267-.933a1.5 1.5 0 011.767-1.052l3.223.716A1.5 1.5 0 0118 15.352V16.5a1.5 1.5 0 01-1.5 1.5H15c-1.149 0-2.263-.15-3.326-.43A13.022 13.022 0 012.43 8.326 13.019 13.019 0 012 5V3.5z" clip-rule="evenodd"/>
                    </svg>
                    <span>+1 (555) 123-4567</span>
                </div>
            </div>
        </div>
    </div>
</aside>

{{-- EDGE SWIPE --}}
<div
    class="fixed inset-y-0 left-0 w-4 z-30 lg:hidden"
    @touchstart.passive="edgeSwipeStart($event)"
    @touchmove.passive="edgeSwipeMove($event)"
    @touchend="edgeSwipeEnd()"
></div>

{{-- SPACER --}}
<div class="h-[76px] lg:h-[96px]"></div>

</div>

<script>
function mobileNav() {
    return {
        open: false,
        scrolled: false,
        touchStartX: 0,
        drawerOffset: 0,
        isSwiping: false,
        edgeSwipeStartX: 0,
        edgeSwiping: false,
        
        init() {
            window.addEventListener('scroll', () => {
                this.scrolled = window.scrollY > 20;
            });
        },
        
        toggle() {
            this.open = !this.open;
            if (this.open) {
                document.body.classList.add('overflow-hidden');
            } else {
                document.body.classList.remove('overflow-hidden');
            }
        },
        
        close() {
            this.open = false;
            document.body.classList.remove('overflow-hidden');
        },
        
        startSwipe(e) {
            this.touchStartX = e.touches[0].clientX;
            this.drawerOffset = 0;
            this.isSwiping = true;
        },
        
        moveSwipe(e) {
            if (!this.isSwiping) return;
            
            const currentX = e.touches[0].clientX;
            this.drawerOffset = Math.min(currentX - this.touchStartX, 0);
            
            if (this.drawerOffset < -50) {
                this.close();
                this.isSwiping = false;
            }
        },
        
        endSwipe() {
            this.isSwiping = false;
            if (this.drawerOffset < -30) {
                this.close();
            }
            this.drawerOffset = 0;
        },
        
        edgeSwipeStart(e) {
            this.edgeSwipeStartX = e.touches[0].clientX;
            this.edgeSwiping = true;
        },
        
        edgeSwipeMove(e) {
            if (!this.edgeSwiping || this.open) return;
            
            const currentX = e.touches[0].clientX;
            const deltaX = currentX - this.edgeSwipeStartX;
            
            if (deltaX > 30 && deltaX < 100) {
                this.open = true;
                document.body.classList.add('overflow-hidden');
                this.edgeSwiping = false;
            }
        },
        
        edgeSwipeEnd() {
            this.edgeSwiping = false;
        },
        
        get drawerStyle() {
            return {
                transform: `translateX(${this.drawerOffset}px)`,
                transition: this.isSwiping ? 'none' : 'transform 0.3s ease-out'
            };
        }
    }
}
</script>

<style>
[x-cloak] { display: none !important; }

/* Smooth scroll behavior */
html {
    scroll-behavior: smooth;
}

/* Custom scrollbar for drawer */
aside::-webkit-scrollbar {
    width: 4px;
}

aside::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.1);
    border-radius: 10px;
}

aside::-webkit-scrollbar-thumb {
    background: rgba(255, 255, 255, 0.3);
    border-radius: 10px;
}

aside::-webkit-scrollbar-thumb:hover {
    background: rgba(255, 255, 255, 0.5);
}
</style>