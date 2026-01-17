{{-- sections/hero.blade.php --}}
<section class="relative bg-gradient-to-br from-purple-900 via-purple-800 to-indigo-900 text-white overflow-hidden">
    <!-- Animated Wave Background -->
    <div class="absolute inset-0 overflow-hidden opacity-20">
        <div class="absolute -bottom-10 left-0 right-0">
            <svg class="relative w-full h-64" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z" 
                      class="fill-purple-500 animate-wave" opacity="0.25"></path>
                <path d="M0,0V15.81C13,36.92,27.64,56.86,47.69,72.05,99.41,111.27,165,111,224.58,91.58c31.15-10.15,60.09-26.07,89.67-39.8,40.92-19,84.73-46,130.83-49.67,36.26-2.85,70.9,9.42,98.6,31.56,31.77,25.39,62.32,62,103.63,73,40.44,10.79,81.35-6.69,119.13-24.28s75.16-39,116.92-43.05c59.73-5.85,113.28,22.88,168.9,38.84,30.2,8.66,59,6.17,87.09-7.5,22.43-10.89,48-26.93,60.65-49.24V0Z" 
                      class="fill-pink-500 animate-wave" opacity="0.25" style="animation-delay: -5s;"></path>
                <path d="M0,0V5.63C149.93,59,314.09,71.32,475.83,42.57c43-7.64,84.23-20.12,127.61-26.46,59-8.63,112.48,12.24,165.56,35.4C827.93,77.22,886,95.24,951.2,90c86.53-7,172.46-45.71,248.8-84.81V0Z" 
                      class="fill-blue-500 animate-wave" opacity="0.25" style="animation-delay: -10s;"></path>
            </svg>
        </div>
        <div class="absolute -bottom-20 left-0 right-0">
            <svg class="relative w-full h-80" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z" 
                      class="fill-purple-400 animate-wave" opacity="0.15"></path>
                <path d="M0,0V15.81C13,36.92,27.64,56.86,47.69,72.05,99.41,111.27,165,111,224.58,91.58c31.15-10.15,60.09-26.07,89.67-39.8,40.92-19,84.73-46,130.83-49.67,36.26-2.85,70.9,9.42,98.6,31.56,31.77,25.39,62.32,62,103.63,73,40.44,10.79,81.35-6.69,119.13-24.28s75.16-39,116.92-43.05c59.73-5.85,113.28,22.88,168.9,38.84,30.2,8.66,59,6.17,87.09-7.5,22.43-10.89,48-26.93,60.65-49.24V0Z" 
                      class="fill-pink-400 animate-wave" opacity="0.15" style="animation-delay: -2s;"></path>
            </svg>
        </div>
    </div>

    <!-- Original decorative elements -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-purple-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-float"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-indigo-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-float" style="animation-delay: 2s;"></div>
    </div>

    <!-- Floating particles -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        @for($i = 0; $i < 15; $i++)
            <div class="absolute w-2 h-2 bg-white/10 rounded-full animate-float-particles"
                 style="
                    left: {{ rand(5, 95) }}%;
                    top: {{ rand(5, 95) }}%;
                    animation-delay: {{ rand(0, 10) }}s;
                    animation-duration: {{ rand(10, 30) }}s;
                 ">
            </div>
        @endfor
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24 relative z-10">
        <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
            {{-- LEFT CONTENT --}}
            <div class="text-left animate-fade-in-up">
                <div class="mb-4">
                    <span class="inline-flex items-center px-4 py-2 rounded-full bg-gradient-to-r from-purple-700/50 to-pink-700/50 text-purple-100 text-sm font-semibold backdrop-blur-sm">
                        {{ $section->data['badge'] ?? 'Featured Courses' }}
                    </span>
                </div>
                
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold leading-tight mb-6">
                    <span class="block animate-fade-in-up" style="animation-delay: 0.2s;">{{ $section->title }}</span>
                    <span class="block text-transparent bg-clip-text bg-gradient-to-r from-yellow-300 to-pink-300 mt-2 animate-fade-in-up" style="animation-delay: 0.4s;">
                        {{ $section->data['highlight'] ?? 'Your Future Starts Here' }}
                    </span>
                </h1>

                <p class="text-lg md:text-xl text-purple-100 max-w-xl mb-8 leading-relaxed animate-fade-in-up" style="animation-delay: 0.6s;">
                    {{ $section->data['subtitle'] ?? 'Discover programs that match your passion and career goals' }}
                </p>

                {{-- STATS --}}
                @if(!empty($section->data['stats']))
                    <div class="flex flex-wrap gap-8 mb-8 animate-fade-in-up" style="animation-delay: 0.8s;">
                        @foreach($section->data['stats'] as $stat)
                            <div class="text-center">
                                <div class="text-2xl md:text-3xl font-bold text-yellow-300">{{ $stat['value'] }}</div>
                                <div class="text-sm text-purple-200">{{ $stat['label'] }}</div>
                            </div>
                        @endforeach
                    </div>
                @endif

                {{-- BUTTONS --}}
                @if(!empty($section->data['buttons']))
                    <div class="flex flex-wrap gap-4 animate-fade-in-up" style="animation-delay: 1s;">
                        @foreach($section->data['buttons'] as $btn)
                            <a href="{{ $btn['url'] }}"
                               class="inline-flex items-center justify-center
                                      bg-gradient-to-r from-yellow-400 to-yellow-500 text-purple-900
                                      font-semibold px-8 py-4 rounded-xl
                                      hover:from-yellow-300 hover:to-yellow-400 
                                      transform hover:-translate-y-1 hover:scale-105 transition-all duration-300
                                      shadow-lg hover:shadow-xl hover:shadow-yellow-500/25
                                      animate-pulse-subtle">
                                {{ $btn['label'] }}
                                @if($btn['icon'] ?? false)
                                    <span class="ml-2 transition-transform group-hover:translate-x-1">→</span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- RIGHT SEARCH BOX --}}
            <div class="relative animate-fade-in-up" style="animation-delay: 0.5s;">
                <div class="bg-white/10 backdrop-blur-xl rounded-2xl p-8 shadow-2xl border border-white/20 hover:border-white/30 transition-all duration-500 hover:shadow-3xl">
                    <form action="{{ url('/courses') }}" method="GET">
                        <div class="mb-6">
                            <h3 class="text-2xl font-bold mb-2">Find Your Course</h3>
                            <p class="text-purple-200 text-sm">Search from our extensive catalog of programs</p>
                        </div>

                        {{-- LEVEL OPTIONS --}}
                        <div class="mb-8">
                            <label class="block text-sm font-semibold mb-3 text-purple-100">Course Level</label>
                            <div class="flex flex-wrap gap-3">
                                @foreach($levels ?? [] as $level)
                                    <label class="inline-flex items-center">
                                        <input
                                            type="radio"
                                            name="level"
                                            value="{{ $level->slug }}"
                                            class="hidden peer"
                                        >
                                        <span class="px-4 py-2 rounded-lg bg-white/10 text-purple-100 
                                               peer-checked:bg-gradient-to-r peer-checked:from-pink-500 peer-checked:to-purple-500 
                                               peer-checked:text-white cursor-pointer transition-all duration-300
                                               hover:bg-white/20 hover:scale-105">
                                            {{ $level->name }}
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        {{-- SEARCH INPUT --}}
                        <div class="mb-6">
                            <label class="block text-sm font-semibold mb-3 text-purple-100">What are you looking for?</label>
                            <div class="relative flex overflow-hidden rounded-xl bg-white/10 group/input">
                                <div class="absolute left-4 top-1/2 transform -translate-y-1/2 text-purple-300 group-hover/input:text-pink-300 transition-colors duration-300">
                                    🔍
                                </div>
                                <input
                                    type="text"
                                    name="search"
                                    placeholder="Course name, keywords or UCAS code"
                                    class="w-full pl-12 pr-4 py-4 bg-transparent text-white placeholder-purple-300 outline-none focus:placeholder-purple-400 transition-all duration-300"
                                >
                                <div class="absolute inset-0 border border-transparent group-hover/input:border-pink-500/30 rounded-xl pointer-events-none transition-all duration-300"></div>
                            </div>
                        </div>

                        {{-- ADDITIONAL FILTERS (Optional) --}}
                        @if(!empty($section->data['show_filters']))
                            <div class="mb-6">
                                <div class="grid grid-cols-2 gap-4">
                                    <select class="w-full px-4 py-3 rounded-lg bg-white/10 text-white outline-none border border-white/20 focus:border-pink-500/50 transition-all duration-300">
                                        <option value="" class="text-gray-800">Category</option>
                                        <option value="engineering" class="text-gray-800">Engineering</option>
                                        <option value="business" class="text-gray-800">Business</option>
                                    </select>
                                    <select class="w-full px-4 py-3 rounded-lg bg-white/10 text-white outline-none border border-white/20 focus:border-pink-500/50 transition-all duration-300">
                                        <option value="" class="text-gray-800">Duration</option>
                                        <option value="1" class="text-gray-800">1 Year</option>
                                        <option value="2" class="text-gray-800">2 Years</option>
                                    </select>
                                </div>
                            </div>
                        @endif

                        <button
                            type="submit"
                            class="w-full bg-gradient-to-r from-pink-500 to-purple-500 text-white font-semibold 
                                   py-4 rounded-xl hover:from-pink-600 hover:to-purple-600 
                                   transition-all duration-300 transform hover:-translate-y-1 hover:scale-105
                                   shadow-lg hover:shadow-xl hover:shadow-purple-500/25 flex items-center justify-center gap-2
                                   group/btn">
                            Search Courses
                            <span class="text-lg transition-transform duration-300 group-hover/btn:translate-x-2">→</span>
                        </button>

                        <div class="mt-6 text-center">
                            <a href="{{ url('/courses') }}"
                               class="text-sm text-purple-200 hover:text-white underline hover:no-underline transition-all duration-300 hover:scale-105 inline-block">
                                Browse all courses
                            </a>
                            <span class="text-purple-400 mx-2">•</span>
                            <a href="{{ url('/programs') }}"
                               class="text-sm text-purple-200 hover:text-white underline hover:no-underline transition-all duration-300 hover:scale-105 inline-block">
                                View programs by faculty
                            </a>
                        </div>
                    </form>
                </div>

                {{-- Floating elements around search box --}}
                <div class="absolute -top-4 -right-4 w-24 h-24 bg-gradient-to-r from-pink-500/20 to-purple-500/20 rounded-full blur-xl animate-pulse-slow"></div>
                <div class="absolute -bottom-4 -left-4 w-16 h-16 bg-gradient-to-r from-yellow-400/20 to-pink-400/20 rounded-full blur-xl animate-pulse-slow" style="animation-delay: 1s;"></div>
            </div>
        </div>
    </div>

    {{-- SCROLL INDICATOR --}}
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 z-20">
        <a href="#features" class="animate-bounce-slow block">
            <div class="w-10 h-16 border-2 border-white/30 rounded-full flex justify-center group/scroll hover:border-white/50 transition-all duration-300">
                <div class="w-1 h-3 bg-white/50 rounded-full mt-3 group-hover/scroll:bg-white transition-all duration-300"></div>
            </div>
        </a>
    </div>
</section>

<style>
    @keyframes wave {
        0% {
            transform: translateX(0) translateY(0);
        }
        50% {
            transform: translateX(-25%) translateY(-10px);
        }
        100% {
            transform: translateX(0) translateY(0);
        }
    }

    @keyframes float {
        0%, 100% {
            transform: translateY(0) rotate(0deg);
        }
        50% {
            transform: translateY(-20px) rotate(1deg);
        }
    }

    @keyframes float-particles {
        0%, 100% {
            transform: translateY(0) translateX(0);
            opacity: 0.1;
        }
        25% {
            transform: translateY(-20px) translateX(10px);
            opacity: 0.3;
        }
        50% {
            transform: translateY(-10px) translateX(-15px);
            opacity: 0.2;
        }
        75% {
            transform: translateY(-15px) translateX(5px);
            opacity: 0.25;
        }
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes bounce-slow {
        0%, 100% {
            transform: translateY(0);
        }
        50% {
            transform: translateY(-10px);
        }
    }

    @keyframes pulse-subtle {
        0%, 100% {
            box-shadow: 0 10px 25px rgba(245, 158, 11, 0.1);
        }
        50% {
            box-shadow: 0 10px 25px rgba(245, 158, 11, 0.2);
        }
    }

    @keyframes pulse-slow {
        0%, 100% {
            opacity: 0.2;
            transform: scale(1);
        }
        50% {
            opacity: 0.3;
            transform: scale(1.05);
        }
    }

    .animate-wave {
        animation: wave 15s ease-in-out infinite;
    }

    .animate-float {
        animation: float 20s ease-in-out infinite;
    }

    .animate-float-particles {
        animation: float-particles linear infinite;
    }

    .animate-fade-in-up {
        animation: fadeInUp 0.8s ease-out forwards;
    }

    .animate-bounce-slow {
        animation: bounce-slow 2s ease-in-out infinite;
    }

    .animate-pulse-subtle {
        animation: pulse-subtle 2s ease-in-out infinite;
    }

    .animate-pulse-slow {
        animation: pulse-slow 3s ease-in-out infinite;
    }
</style>