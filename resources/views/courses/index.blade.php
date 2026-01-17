@extends('layouts.app')

@section('title', 'Courses')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-16">

    <h1 class="text-3xl font-bold mb-8">Courses</h1>

    {{-- FILTER FORM --}}
    <form method="GET" class="grid md:grid-cols-4 gap-4 mb-10">

        {{-- Search --}}
        <input type="text"
               name="search"
               value="{{ request('search') }}"
               placeholder="Search courses"
               class="border px-4 py-2 rounded">

        {{-- Faculty --}}
        <select name="faculty" class="border px-4 py-2 rounded">
            <option value="">All faculties</option>
            @foreach($faculties as $faculty)
                <option value="{{ $faculty->slug }}"
                    @selected(request('faculty') === $faculty->slug)>
                    {{ $faculty->name }}
                </option>
            @endforeach
        </select>

        {{-- Level --}}
        <select name="level" class="border px-4 py-2 rounded">
            <option value="">All levels</option>
            @foreach($levels as $level)
                <option value="{{ $level->slug }}"
                    @selected(request('level') === $level->slug)>
                    {{ $level->name }}
                </option>
            @endforeach
        </select>

        {{-- Submit --}}
        <button type="submit"
                class="bg-blue-900 text-white px-4 py-2 rounded">
            Filter
        </button>
    </form>

    {{-- COURSE LIST --}}
    @if($courses->count())
        <div class="grid md:grid-cols-3 gap-8">
            @foreach($courses as $course)
                <div class="border rounded overflow-hidden bg-white">

                    {{-- COURSE IMAGE --}}
                    @if($course->image)
                        <img src="{{ asset('storage/'.$course->image) }}"
                             alt="{{ $course->title }}"
                             class="w-full h-40 object-cover">
                    @endif

                    <div class="p-6">
                        <h2 class="font-semibold text-lg mb-2">
                            {{ $course->title }}
                        </h2>

                        <p class="text-sm text-gray-600 mb-2">
                            {{ $course->degree }}
                            · {{ $course->category->name ?? '' }}
                            · {{ $course->faculty->name ?? '' }}
                        </p>

                        <p class="text-gray-600 mb-4">
                            {{ $course->summary }}
                        </p>

                        <a href="{{ url('/courses/'.$course->slug) }}"
                           class="text-blue-900 font-medium">
                            View course →
                        </a>
                    </div>

                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-10">
            {{ $courses->links() }}
        </div>
    @else
        <p class="text-gray-500">
            No courses found.
        </p>
    @endif

</div>
@endsection
