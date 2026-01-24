<div 
    x-data="enterpriseNav()" 
    x-init="init()" 
    @keydown.escape.window="close()"
    class="font-sans antialiased text-slate-900"
>
    {{-- 1. TOP UTILITY STRIP --}}
    <div class="hidden lg:block bg-slate-900 text-white/70 py-2 border-b border-white/10">
        <div class="max-w-7xl mx-auto px-6 flex justify-between items-center text-[12px] font-medium tracking-wide">
            <div class="flex items-center gap-4">
                <span class="flex items-center gap-2">
                    <span class="relative flex h-2 w-2">
                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                      <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                    </span>
                    System Status: Operational
                </span>
                <span class="w-px h-3 bg-white/20"></span>
                <a href="/investors" class="hover:text-white transition-colors">Investor Relations</a>
            </div>
            <div class="flex items-center gap-6">
                @foreach($utilityMenu?->items ?? [] as $item)
                    <a href="{{ $item->url }}" class="hover:text-white transition-colors">{{ $item->title }}</a>
                @endforeach
                <a href="/login" class="flex items-center gap-1 text-white hover:text-indigo-400 transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                    Client Login
                </a>
            </div>
        </div>
    </div>

    {{-- 2. MAIN NAVIGATION --}}
    <header 
        :class="{ 'bg-white/95 shadow-sm border-slate-200': scrolled, 'bg-white border-transparent': !scrolled }"
        class="sticky top-0 z-40 w-full backdrop-blur-md border-b transition-all duration-300"
    >
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex h-20 items-center justify-between">
                
                {{-- LOGO SECTION --}}
                <div class="flex-shrink-0">
                    <a href="/" class="flex items-center gap-2 group">
                        <div class="w-10 h-10 bg-indigo-600 rounded-lg flex items-center justify-center transition-transform group-hover:rotate-3">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                        <div class="flex flex-col leading-none">
                            <span class="text-xl font-black tracking-tighter text-slate-900 uppercase">EAMU</span>
                            <span class="text-[10px] font-bold tracking-[0.2em] text-slate-400 uppercase">Enterprise</span>
                        </div>
                    </a>
                </div>

                {{-- DESKTOP LINKS --}}
                <nav class="hidden lg:flex items-center gap-2">
                    @foreach($mainMenu->items ?? [] as $item)
                        <div class="relative group">
                            <a 
                                href="{{ $item->url }}" 
                                class="px-4 py-2 text-[14px] font-bold text-slate-600 hover:text-indigo-600 rounded-md transition-all flex items-center gap-1"
                            >
                                {{ $item->title }}
                                @if(isset($item->has_children))
                                <svg class="w-4 h-4 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                @endif
                            </a>
                            <span class="absolute bottom-0 left-4 right-4 h-0.5 bg-indigo-600 scale-x-0 group-hover:scale-x-100 transition-transform origin-left"></span>
                        </div>
                    @endforeach
                </nav>

                {{-- DESKTOP CTAS --}}
                <div class="hidden lg:flex items-center gap-3">
                    <a href="/contact" class="px-5 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-100 rounded-lg transition-colors">
                        Talk to Sales
                    </a>
                    <a href="/get-started" class="bg-indigo-600 text-white px-6 py-2.5 rounded-lg text-sm font-bold hover:bg-indigo-700 transition-all shadow-md shadow-indigo-100 ring-1 ring-indigo-700/10">
                        Get Started
                    </a>
                </div>

                {{-- MOBILE TOGGLE --}}
                <button @click="toggle()" class="lg:hidden p-2.5 rounded-lg bg-slate-50 text-slate-600 hover:bg-slate-100 transition-all border border-slate-200">
                    <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h8m-8 6h16"/></svg>
                    <svg x-show="open" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>
    </header>

    {{-- 3. MOBILE SIDE PANEL --}}
    <div x-show="open" class="fixed inset-0 z-50 lg:hidden" role="dialog" aria-modal="true">
        {{-- Backdrop --}}
        <div 
            x-show="open" 
            x-transition:enter="ease-out duration-300" 
            x-transition:enter-start="opacity-0" 
            x-transition:enter-end="opacity-100" 
            class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" 
            @click="close()"
        ></div>

        {{-- Panel --}}
        <aside 
            x-show="open" 
            x-transition:enter="transition ease-in-out duration-400 transform" 
            x-transition:enter-start="translate-x-full" 
            x-transition:enter-end="translate-x-0" 
            x-transition:leave="transition ease-in-out duration-400 transform" 
            x-transition:leave-start="translate-x-0" 
            x-transition:leave-end="translate-x-full"
            class="fixed inset-y-0 right-0 w-[85%] max-w-sm bg-white shadow-2xl flex flex-col"
        >
            <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                <span class="text-xs font-black uppercase tracking-widest text-slate-400">Navigation</span>
                <button @click="close()" class="p-2 rounded-full hover:bg-white text-slate-400 shadow-sm border border-slate-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <nav class="flex-1 px-4 py-8 space-y-1 overflow-y-auto">
                @foreach($mainMenu->items ?? [] as $item)
                    <a href="{{ $item->url }}" class="flex items-center justify-between p-4 text-lg font-bold text-slate-800 hover:bg-indigo-50 hover:text-indigo-600 rounded-xl transition-all group">
                        {{ $item->title }}
                        <svg class="w-5 h-5 opacity-0 group-hover:opacity-100 -translate-x-2 group-hover:translate-x-0 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                    </a>
                @endforeach
            </nav>

            <div class="p-6 space-y-4 bg-slate-50 border-t border-slate-100">
                <a href="/get-started" class="block w-full text-center bg-slate-900 text-white py-4 rounded-xl font-bold shadow-xl shadow-slate-200">
                    Request a Demo
                </a>
                <div class="grid grid-cols-2 gap-3">
                    <a href="/login" class="flex items-center justify-center gap-2 py-3 text-sm font-bold text-slate-600 bg-white border border-slate-200 rounded-lg">
                        Login
                    </a>
                    <a href="/support" class="flex items-center justify-center gap-2 py-3 text-sm font-bold text-slate-600 bg-white border border-slate-200 rounded-lg">
                        Support
                    </a>
                </div>
            </div>
        </aside>
    </div>
</div>

<script>
function enterpriseNav() {
    return {
        open: false,
        scrolled: false,
        
        init() {
            window.addEventListener('scroll', () => {
                this.scrolled = window.scrollY > 20;
            });
        },
        
        toggle() {
            this.open = !this.open;
            document.body.style.overflow = this.open ? 'hidden' : '';
        },
        
        close() {
            this.open = false;
            document.body.style.overflow = '';
        }
    }
}
</script>

<style>
[x-cloak] { display: none !important; }

/* Custom selection color for that enterprise feel */
::selection {
    background: #e0e7ff;
    color: #4338ca;
}
</style>