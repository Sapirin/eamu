{{-- sections/content.blade.php --}}
<section class="py-16">
    <div class="max-w-4xl mx-auto px-6">
        <h2 class="text-2xl font-semibold mb-4">
            {{ $section->title }}
        </h2>

        <div class="prose">
            {!! $section->data['html'] ?? '' !!}
        </div>
    </div>
</section>
