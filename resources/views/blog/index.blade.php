<x-layouts.base>
    <x-slot:title>Blog - Astraloka Community</x-slot:title>

    <!-- Header -->
    <section class="bg-gradient-to-r from-green-50 to-green-100 py-16 px-4">
        <div class="max-w-7xl mx-auto text-center">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Blog</h1>
            <p class="text-gray-600 max-w-xl mx-auto">
                Artikel, tips, dan inspirasi seputar lingkungan hidup dan keberlanjutan.
            </p>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 py-12">
        <div class="flex flex-col lg:flex-row gap-12">

            <!-- Posts Grid -->
            <main class="flex-1">
                @if($posts->isEmpty())
                    <div class="text-center py-16 text-gray-500">
                        <p class="text-lg">Belum ada artikel yang dipublikasikan.</p>
                    </div>
                @else
                    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
                        @foreach($posts as $post)
                            <article class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition">
                                @if($post->featured_image)
                                    <a href="{{ route('blog.show', $post->slug) }}">
                                        <img
                                            src="{{ Storage::url($post->featured_image) }}"
                                            alt="{{ $post->title }}"
                                            class="w-full h-48 object-cover"
                                        >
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
                                        <span>{{ $post->published_at?->translatedFormat('d M Y') ?? $post->created_at->translatedFormat('d M Y') }}</span>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div class="mt-10">
                        {{ $posts->links() }}
                    </div>
                @endif
            </main>

            <!-- Sidebar -->
            <aside class="lg:w-72 shrink-0 space-y-8">

                <!-- Categories -->
                @if($categories->isNotEmpty())
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                        <h3 class="font-bold text-gray-900 mb-4">Kategori</h3>
                        <ul class="space-y-2">
                            @foreach($categories as $category)
                                <li>
                                    <a href="{{ route('blog.category', $category->slug) }}"
                                       class="flex items-center justify-between text-gray-700 hover:text-green-600 transition">
                                        <span>{{ $category->name }}</span>
                                        <span class="bg-green-100 text-green-700 text-xs px-2 py-0.5 rounded-full">
                                            {{ $category->posts_count }}
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Recent Posts -->
                @if($recentPosts->isNotEmpty())
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                        <h3 class="font-bold text-gray-900 mb-4">Artikel Terbaru</h3>
                        <ul class="space-y-4">
                            @foreach($recentPosts as $recent)
                                <li>
                                    <a href="{{ route('blog.show', $recent->slug) }}"
                                       class="text-sm text-gray-700 hover:text-green-600 transition font-medium leading-snug block">
                                        {{ $recent->title }}
                                    </a>
                                    <span class="text-xs text-gray-400">
                                        {{ $recent->published_at?->translatedFormat('d M Y') }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Tags -->
                @if($tags->isNotEmpty())
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                        <h3 class="font-bold text-gray-900 mb-4">Tag</h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach($tags as $tag)
                                <a href="{{ route('blog.tag', $tag->slug) }}"
                                   class="bg-gray-100 hover:bg-green-100 hover:text-green-700 text-gray-700 text-xs px-3 py-1 rounded-full transition">
                                    #{{ $tag->name }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

            </aside>
        </div>
    </div>
</x-layouts.base>
