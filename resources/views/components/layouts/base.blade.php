<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('layouts.head')
    {{ $head ?? '' }}
</head>
<body class="antialiased font-sans bg-white text-gray-900">

    <!-- Navbar -->
    <nav class="sticky top-0 z-50 bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex justify-between items-center">
            <a href="{{ route('home') }}" class="flex items-center gap-2 hover:opacity-80 transition">
                <div class="w-8 h-8 bg-green-600 rounded-full flex items-center justify-center">
                    <span class="text-white font-bold text-lg">A</span>
                </div>
                <span class="font-bold text-xl text-gray-900">Astraloka</span>
            </a>

            <ul class="hidden md:flex gap-8 text-gray-700">
                <li>
                    <a href="{{ route('home') }}" class="hover:text-green-600 transition {{ request()->routeIs('home') ? 'text-green-600 font-medium' : '' }}">
                        Home
                    </a>
                </li>
                <li>
                    <a href="{{ route('team') }}" class="hover:text-green-600 transition {{ request()->routeIs('team') ? 'text-green-600 font-medium' : '' }}">Tim Kami</a>
                </li>
                <li>
                    <a href="{{ route('blog.index') }}" class="hover:text-green-600 transition {{ request()->routeIs('blog.*') ? 'text-green-600 font-medium' : '' }}">Blog</a>
                </li>
            </ul>

            <button
                x-data="{ open: false }"
                @click="open = !open"
                class="md:hidden text-gray-700 hover:text-green-600 transition text-2xl"
                aria-label="Toggle menu"
            >
                ☰
            </button>
        </div>
    </nav>

    <!-- Page Content -->
    <main>
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-8 px-4 mt-16">
        <div class="max-w-7xl mx-auto">
            <div class="grid md:grid-cols-3 gap-8 mb-8">
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center">
                            <span class="text-white font-bold">A</span>
                        </div>
                        <span class="font-bold text-lg">Komunitas Astraloka</span>
                    </div>
                    <p class="text-gray-400">Membangun kesadaran lingkungan untuk masa depan yang berkelanjutan.</p>
                </div>

                <div>
                    <h4 class="font-semibold mb-4">Quick Links</h4>
                    <ul class="text-gray-400 space-y-2">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition">Home</a></li>
                        <li><a href="{{ route('blog.index') }}" class="hover:text-white transition">Blog</a></li>
                        <li><a href="#" class="hover:text-white transition">Services</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-semibold mb-4">Ikuti Kami</h4>
                    <ul class="text-gray-400 space-y-2">
                        <li><a href="#" class="hover:text-white transition">Instagram</a></li>
                        <li><a href="#" class="hover:text-white transition">YouTube</a></li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-800 pt-8 text-center text-gray-400">
                <p>© {{ date('Y') }} Astraloka Community. All rights reserved.</p>
            </div>
        </div>
    </footer>

</body>
</html>
