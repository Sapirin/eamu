@extends('layouts.app')

@section('title', $course->title)

@section('content')

{{-- ================= HERO ================= --}}
<section class="relative text-white">

    @if($course->image)
        <img src="{{ asset('storage/'.$course->image) }}"
             alt="{{ $course->title }}"
             class="absolute inset-0 w-full h-full object-cover">
    @endif

    {{-- Gradient overlay --}}
    <div class="absolute inset-0 bg-gradient-to-r from-blue-950/95 via-blue-900/85 to-blue-800/70"></div>

    <div class="relative max-w-7xl mx-auto px-6 py-28">

        {{-- Breadcrumb --}}
        <p class="text-sm uppercase tracking-wide mb-4 opacity-90">
            {{ $course->category->name ?? 'Course' }}
            @if($course->faculty)
                · {{ $course->faculty->name }}
            @endif
        </p>

        <h1 class="text-4xl md:text-5xl font-bold mb-6 max-w-4xl">
            {{ $course->title }}
        </h1>

        <p class="text-lg max-w-3xl leading-relaxed">
            {{ $course->summary }}
        </p>

        {{-- CTA --}}
        <div class="mt-10 flex flex-wrap gap-4">
            <a href="#apply"
               class="bg-yellow-400 text-black font-semibold px-8 py-4 rounded-full">
                Apply now
            </a>

            <a href="#overview"
               class="border border-white/70 px-8 py-4 rounded-full">
                Course details
            </a>
        </div>

    </div>
</section>

{{-- ================= KEY FACTS ================= --}}
<section class="relative -mt-16 z-10">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid md:grid-cols-4 gap-6 bg-white rounded-2xl shadow-xl p-6 text-sm">

            <div>
                <p class="text-gray-500 uppercase tracking-wide mb-1">Degree</p>
                <p class="font-semibold">{{ $course->degree ?? '—' }}</p>
            </div>

            <div>
                <p class="text-gray-500 uppercase tracking-wide mb-1">Duration</p>
                <p class="font-semibold">{{ $course->duration ?? '—' }}</p>
            </div>

            <div>
                <p class="text-gray-500 uppercase tracking-wide mb-1">Study mode</p>
                <p class="font-semibold">{{ $course->study_mode ?? '—' }}</p>
            </div>

            <div>
                <p class="text-gray-500 uppercase tracking-wide mb-1">Faculty</p>
                <p class="font-semibold">{{ $course->faculty->name ?? '—' }}</p>
            </div>

        </div>
    </div>
</section>

{{-- ================= OVERVIEW ================= --}}
<section id="overview" class="py-24">
    <div class="max-w-4xl mx-auto px-6">
        <h2 class="text-3xl font-semibold mb-10">
            Course overview
        </h2>

        <div class="prose prose-lg max-w-none">
            {!! nl2br(e($course->description)) !!}
        </div>
    </div>
</section>

{{-- ================= ENTRY REQUIREMENTS ================= --}}
@if(!empty($course->entry_requirements))
<section class="bg-gray-50 py-24">
    <div class="max-w-4xl mx-auto px-6">
        <h2 class="text-3xl font-semibold mb-10">
            Entry requirements
        </h2>

        <ul class="list-disc list-inside space-y-3 text-lg">
            @foreach($course->entry_requirements as $req)
                <li>{{ $req['item'] ?? $req }}</li>
            @endforeach
        </ul>
    </div>
</section>
@endif

{{-- ================= FEES ================= --}}
@if(!empty($course->fees))
<section class="py-24">
    <div class="max-w-4xl mx-auto px-6">
        <h2 class="text-3xl font-semibold mb-10">
            Fees
        </h2>

        <div class="overflow-hidden rounded-2xl border">
            <table class="w-full text-lg">
                @foreach($course->fees as $fee)
                    <tr class="border-b last:border-0">
                        <td class="p-4 font-medium bg-gray-50">
                            {{ $fee['label'] ?? '' }}
                        </td>
                        <td class="p-4">
                            {{ $fee['amount'] ?? '' }}
                        </td>
                    </tr>
                @endforeach
            </table>
        </div>
    </div>
</section>
@endif

{{-- ================= APPLY CTA ================= --}}
<section id="apply" class="bg-blue-900 text-white py-28">
    <div class="max-w-4xl mx-auto px-6 text-center">
        <h2 class="text-3xl font-bold mb-6">
            Ready to apply?
        </h2>

        <p class="text-lg mb-10">
            Join {{ config('app.name') }} and start your academic journey.
        </p>

        <div class="flex flex-wrap justify-center gap-6">
            <a href="/apply"
               class="bg-yellow-400 text-black font-semibold px-10 py-4 rounded-full">
                Apply now
            </a>

            <a href="/contact"
               class="border border-white/70 px-10 py-4 rounded-full">
                Contact admissions
            </a>
        </div>
    </div>
</section>

@endsection
