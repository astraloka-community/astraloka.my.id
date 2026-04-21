<x-layouts.base>
    <x-slot:title>{{ $post->meta_title ?: $post->title }} - Astraloka</x-slot:title>
    <x-slot:head>
        @if($post->meta_description)
            <meta name="description" content="{{ $post->meta_description }}">
        @endif
    </x-slot:head>

    <div class="max-w-7xl mx-auto px-4 py-12">
        <div class="flex flex-col lg:flex-row gap-12">

            <!-- Article -->
            <article class="flex-1 min-w-0">

                <!-- Breadcrumb -->
                <nav class="text-sm text-gray-500 mb-6 flex items-center gap-2">
                    <a href="{{ route('blog.index') }}" class="hover:text-green-600 transition">Blog</a>
                    @if($post->category)
                        <span>/</span>
                        <a href="{{ route('blog.category', $post->category->slug) }}" class="hover:text-green-600 transition">
                            {{ $post->category->name }}
                        </a>
                    @endif
                    <span>/</span>
                    <span class="text-gray-700 truncate">{{ $post->title }}</span>
                </nav>

                @if($post->category)
                    <a href="{{ route('blog.category', $post->category->slug) }}"
                       class="inline-block text-xs font-semibold text-green-600 uppercase tracking-wide bg-green-50 px-3 py-1 rounded-full hover:bg-green-100 transition mb-4">
                        {{ $post->category->name }}
                    </a>
                @endif

                <h1 class="text-3xl md:text-4xl font-bold text-gray-900 leading-tight mb-4">
                    {{ $post->title }}
                </h1>

                <div class="flex items-center gap-4 text-sm text-gray-500 mb-8">
                    <span>Oleh <strong class="text-gray-700">{{ $post->author->name }}</strong></span>
                    <span>·</span>
                    <time datetime="{{ $post->published_at?->toDateString() }}">
                        {{ $post->published_at?->translatedFormat('d F Y') ?? $post->created_at->translatedFormat('d F Y') }}
                    </time>
                </div>

                @if($post->featured_image)
                    <img
                        src="{{ Storage::url($post->featured_image) }}"
                        alt="{{ $post->title }}"
                        class="w-full rounded-xl mb-8 aspect-video object-cover"
                    >
                @endif

                @if($post->excerpt)
                    <p class="text-lg text-gray-600 font-medium border-l-4 border-green-400 pl-4 mb-8 italic">
                        {{ $post->excerpt }}
                    </p>
                @endif

                <div class="prose prose-gray prose-lg max-w-none prose-headings:font-bold prose-a:text-green-600 prose-img:rounded-xl">
                    {!! $post->content !!}
                </div>

                <!-- Tags -->
                @if($post->tags->isNotEmpty())
                    <div class="mt-10 pt-6 border-t border-gray-100 flex flex-wrap gap-2 items-center">
                        <span class="text-sm text-gray-500">Tag:</span>
                        @foreach($post->tags as $tag)
                            <a href="{{ route('blog.tag', $tag->slug) }}"
                               class="bg-gray-100 hover:bg-green-100 hover:text-green-700 text-gray-700 text-xs px-3 py-1 rounded-full transition">
                                #{{ $tag->name }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </article>

            <!-- Sidebar -->
            <aside class="lg:w-72 shrink-0 space-y-8">

                @if($related->isNotEmpty())
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                        <h3 class="font-bold text-gray-900 mb-4">Artikel Terkait</h3>
                        <ul class="space-y-4">
                            @foreach($related as $item)
                                <li class="flex gap-3">
                                    @if($item->featured_image)
                                        <img src="{{ Storage::url($item->featured_image) }}"
                                             alt="{{ $item->title }}"
                                             class="w-16 h-16 rounded-lg object-cover shrink-0">
                                    @else
                                        <div class="w-16 h-16 rounded-lg bg-green-100 flex items-center justify-center shrink-0 text-2xl">🌿</div>
                                    @endif
                                    <div>
                                        <a href="{{ route('blog.show', $item->slug) }}"
                                           class="text-sm font-medium text-gray-800 hover:text-green-600 transition leading-snug line-clamp-2">
                                            {{ $item->title }}
                                        </a>
                                        <p class="text-xs text-gray-400 mt-1">
                                            {{ $item->published_at?->translatedFormat('d M Y') }}
                                        </p>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="bg-green-50 rounded-xl p-6">
                    <h3 class="font-bold text-gray-900 mb-2">Jelajahi Blog</h3>
                    <p class="text-sm text-gray-600 mb-4">Temukan lebih banyak artikel tentang lingkungan.</p>
                    <a href="{{ route('blog.index') }}"
                       class="inline-block bg-green-600 text-white text-sm font-semibold px-4 py-2 rounded-lg hover:bg-green-700 transition">
                        Lihat Semua →
                    </a>
                </div>

            </aside>
        </div>
    </div>
</x-layouts.base>
