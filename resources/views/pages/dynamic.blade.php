@extends('layouts.app')

@section('title', $page->title)
@section('meta_description', $page->meta_description)

@section('content')

    @forelse($sections as $section)
        @includeIf('sections.' . $section->type, ['section' => $section])
    @empty
        <div class="max-w-5xl mx-auto px-6 py-20 text-center">
            <h1 class="text-3xl font-bold mb-4">
                {{ $page->title }}
            </h1>
            <p class="text-gray-500">
                Homepage content will be available soon.
            </p>
        </div>
    @endforelse

@endsection
