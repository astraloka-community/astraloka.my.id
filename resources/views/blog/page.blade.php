<x-layouts.base>
    <x-slot:title>{{ $page->meta_title ?: $page->title }} - Astraloka</x-slot:title>
    <x-slot:head>
        @if($page->meta_description)
            <meta name="description" content="{{ $page->meta_description }}">
        @endif
    </x-slot:head>

    <div class="max-w-4xl mx-auto px-4 py-16">
        <h1 class="text-4xl font-bold text-gray-900 mb-8">{{ $page->title }}</h1>

        <div class="prose prose-gray prose-lg max-w-none prose-headings:font-bold prose-a:text-green-600 prose-img:rounded-xl">
            {!! $page->content !!}
        </div>
    </div>
</x-layouts.base>
