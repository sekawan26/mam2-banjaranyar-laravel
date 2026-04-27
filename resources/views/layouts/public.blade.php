<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $profile->name) — {{ $profile->tagline }}</title>
    <meta name="description" content="{{ $profile->tagline }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-white text-slate-900 antialiased">
    <header class="sticky top-0 z-40 bg-green-700 text-white shadow-md">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between py-4">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    @if ($profile->logo_url)
                        <img src="{{ $profile->logo_url }}" alt="Logo" class="h-10 w-10 rounded-full bg-white object-contain p-1">
                    @else
                        <div class="h-10 w-10 rounded-full bg-amber-400 flex items-center justify-center font-bold text-green-900">M2</div>
                    @endif
                    <div class="leading-tight">
                        <div class="text-sm font-semibold">{{ $profile->name }}</div>
                        <div class="text-xs text-green-100">{{ Str::limit($profile->tagline, 40) }}</div>
                    </div>
                </a>
                <nav class="hidden lg:flex items-center gap-1 text-sm">
                    @php($links = [
                        ['href' => route('home'), 'label' => 'Beranda', 'active' => request()->routeIs('home')],
                        ['href' => route('profil'), 'label' => 'Profil', 'active' => request()->routeIs('profil')],
                        ['href' => route('program'), 'label' => 'Program', 'active' => request()->routeIs('program')],
                        ['href' => route('guru-karyawan'), 'label' => 'Guru & Karyawan', 'active' => request()->routeIs('guru-karyawan')],
                        ['href' => route('berita.index'), 'label' => 'Berita', 'active' => request()->routeIs('berita.*')],
                        ['href' => route('galeri'), 'label' => 'Galeri', 'active' => request()->routeIs('galeri')],
                        ['href' => route('kontak'), 'label' => 'Kontak', 'active' => request()->routeIs('kontak')],
                    ])
                    @foreach ($links as $link)
                        <a href="{{ $link['href'] }}"
                           class="px-3 py-2 rounded-md transition {{ $link['active'] ? 'bg-green-800 text-amber-300' : 'hover:bg-green-600' }}">
                            {{ $link['label'] }}
                        </a>
                    @endforeach
                    <a href="{{ route('ppdb') }}" class="ml-2 px-4 py-2 rounded-md bg-amber-400 text-green-900 font-semibold hover:bg-amber-300">
                        PPDB
                    </a>
                </nav>
                <button type="button" x-data x-on:click="$dispatch('toggle-menu')" class="lg:hidden p-2 rounded hover:bg-green-600" aria-label="Menu">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
            <div x-data="{ open: false }" x-on:toggle-menu.window="open = !open" x-show="open" x-cloak class="lg:hidden pb-4 space-y-1">
                @foreach ($links as $link)
                    <a href="{{ $link['href'] }}" class="block px-3 py-2 rounded hover:bg-green-600 {{ $link['active'] ? 'bg-green-800 text-amber-300' : '' }}">{{ $link['label'] }}</a>
                @endforeach
                <a href="{{ route('ppdb') }}" class="block px-3 py-2 rounded bg-amber-400 text-green-900 font-semibold">PPDB</a>
            </div>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="mt-16 bg-green-900 text-green-100">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-10 grid md:grid-cols-3 gap-8">
            <div>
                <div class="flex items-center gap-3">
                    @if ($profile->logo_url)
                        <img src="{{ $profile->logo_url }}" alt="Logo" class="h-10 w-10 rounded-full bg-white object-contain p-1">
                    @else
                        <div class="h-10 w-10 rounded-full bg-amber-400 flex items-center justify-center font-bold text-green-900">M2</div>
                    @endif
                    <div class="text-white font-semibold">{{ $profile->name }}</div>
                </div>
                <p class="mt-3 text-sm">{{ $profile->tagline }}</p>
            </div>
            <div>
                <div class="text-white font-semibold mb-2">Kontak</div>
                <p class="text-sm whitespace-pre-line">{{ $profile->address }}</p>
                <p class="text-sm mt-2">Telp: {{ $profile->phone }}</p>
                <p class="text-sm">Email: {{ $profile->email }}</p>
            </div>
            <div>
                <div class="text-white font-semibold mb-2">Ikuti Kami</div>
                <div class="flex gap-3">
                    @if ($profile->facebook_url)<a href="{{ $profile->facebook_url }}" class="hover:text-amber-300">Facebook</a>@endif
                    @if ($profile->instagram_url)<a href="{{ $profile->instagram_url }}" class="hover:text-amber-300">Instagram</a>@endif
                    @if ($profile->youtube_url)<a href="{{ $profile->youtube_url }}" class="hover:text-amber-300">YouTube</a>@endif
                </div>
            </div>
        </div>
        <div class="border-t border-green-800">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-4 text-center text-sm">
                © {{ date('Y') }} {{ $profile->name }}. Hak cipta dilindungi.
            </div>
        </div>
    </footer>

    <script src="//unpkg.com/alpinejs" defer></script>
</body>
</html>
