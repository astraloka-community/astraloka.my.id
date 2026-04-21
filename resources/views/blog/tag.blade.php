<x-layouts.base>
    <x-slot:title>Tag: #{{ $tag->name }} - Astraloka Blog</x-slot:title>

    <!-- Header -->
    <section class="bg-gradient-to-r from-green-50 to-green-100 py-16 px-4">
        <div class="max-w-7xl mx-auto text-center">
            <p class="text-sm font-semibold text-green-600 mb-2 uppercase tracking-wide">Tag</p>
            <h1 class="text-4xl font-bold text-gray-900 mb-4">#{{ $tag->name }}</h1>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 py-12">
        <div class="flex flex-col lg:flex-row gap-12">

            <main class="flex-1">
                <p class="text-sm text-gray-500 mb-6">{{ $posts->total() }} artikel ditemukan</p>

                @if($posts->isEmpty())
                    <div class="text-center py-16 text-gray-500">
                        <p class="text-lg">Belum ada artikel dengan tag ini.</p>
                        <a href="{{ route('blog.index') }}" class="mt-4 inline-block text-green-600 hover:underline">← Kembali ke Blog</a>
                    </div>
                @else
                    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
                        @foreach($posts as $post)
                            <article class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition">
                                @if($post->featured_image)
                                    <a href="{{ route('blog.show', $post->slug) }}">
                                        <img src="{{ Storage::url($post->featured_image) }}" alt="{{ $post->title }}" class="w-full h-48 object-cover">
                                    </a>
                                @else
                                    <div class="w-full h-48 bg-gradient-to-br from-green-100 to-green-200 flex items-center justify-center">
                                        <span class="text-4xl">🌿</span>
                                    </div>
                                @endif
                                <div class="p-5">
                                    @if($post->category)
                                        <a href="{{ route('blog.category', $post->category->slug) }}"
                                           class="text-xs font-semibold text-green-600 uppercase tracking-wide hover:underline">
                                            {{ $post->category->name }}
                                        </a>
                                    @endif
                                    <h2 class="mt-2 text-lg font-bold text-gray-900 leading-snug">
                                        <a href="{{ route('blog.show', $post->slug) }}" class="hover:text-green-600 transition">
                                            {{ $post->title }}
                                        </a>
                                    </h2>
                                    @if($post->excerpt)
                                        <p class="mt-2 text-gray-600 text-sm line-clamp-3">{{ $post->excerpt }}</p>
                                    @endif
                                    <div class="mt-4 flex items-center justify-between text-xs text-gray-400">
                                        <span>{{ $post->author->name }}</span>
                                        <span>{{ $post->published_at?->translatedFormat('d M Y') }}</span>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                    <div class="mt-10">{{ $posts->links() }}</div>
                @endif
            </main>

            <aside class="lg:w-72 shrink-0 space-y-8">
                @if($categories->isNotEmpty())
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                        <h3 class="font-bold text-gray-900 mb-4">Kategori</h3>
                        <ul class="space-y-2">
                            @foreach($categories as $cat)
                                <li>
                                    <a href="{{ route('blog.category', $cat->slug) }}"
                                       class="flex items-center justify-between text-gray-700 hover:text-green-600 transition">
                                        <span>{{ $cat->name }}</span>
                                        <span class="bg-green-100 text-green-700 text-xs px-2 py-0.5 rounded-full">{{ $cat->posts_count }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @if($tags->isNotEmpty())
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                        <h3 class="font-bold text-gray-900 mb-4">Tag Lainnya</h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach($tags as $t)
                                <a href="{{ route('blog.tag', $t->slug) }}"
                                   class="text-xs px-3 py-1 rounded-full transition {{ $t->id === $tag->id ? 'bg-green-600 text-white' : 'bg-gray-100 hover:bg-green-100 hover:text-green-700 text-gray-700' }}">
                                    #{{ $t->name }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </aside>
        </div>
    </div>
</x-layouts.base>
