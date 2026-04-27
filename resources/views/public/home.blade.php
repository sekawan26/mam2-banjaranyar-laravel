@extends('layouts.public')
@section('title', 'Beranda')

@section('content')
    <section class="relative overflow-hidden bg-gradient-to-br from-green-700 via-green-600 to-amber-500 text-white">
        @if ($profile->hero_image)
            <img src="{{ $profile->hero_image }}" alt="Hero" class="absolute inset-0 h-full w-full object-cover opacity-20">
        @endif
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-20 md:py-28">
            <div class="max-w-3xl">
                <span class="inline-block px-3 py-1 rounded-full bg-amber-300 text-green-900 text-xs font-semibold">Madrasah Aliyah Muhammadiyah</span>
                <h1 class="mt-4 text-4xl md:text-6xl font-bold leading-tight">{{ $profile->name }}</h1>
                <p class="mt-4 text-lg md:text-xl text-green-50">{{ $profile->tagline }}</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('ppdb') }}" class="px-6 py-3 rounded-md bg-amber-400 text-green-900 font-semibold hover:bg-amber-300">Daftar PPDB</a>
                    <a href="{{ route('profil') }}" class="px-6 py-3 rounded-md border-2 border-white/80 hover:bg-white hover:text-green-800 transition">Tentang Kami</a>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h2 class="text-3xl font-bold text-green-800">Program Unggulan</h2>
                <p class="mt-2 text-slate-600">Program-program yang kami tawarkan untuk mencetak generasi Islami berprestasi.</p>
            </div>
            <div class="mt-10 grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($programs as $program)
                    <div class="rounded-xl bg-white border border-slate-200 p-6 hover:shadow-lg transition">
                        <div class="text-4xl">{{ $program->icon }}</div>
                        <h3 class="mt-3 font-semibold text-green-800">{{ $program->name }}</h3>
                        <p class="mt-2 text-sm text-slate-600">{{ Str::limit($program->description, 120) }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @if ($news->count() > 0)
    <section class="py-16 bg-slate-50">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex items-end justify-between flex-wrap gap-4">
                <div>
                    <h2 class="text-3xl font-bold text-green-800">Berita Terbaru</h2>
                    <p class="mt-2 text-slate-600">Kabar terkini dari {{ $profile->name }}.</p>
                </div>
                <a href="{{ route('berita.index') }}" class="text-green-700 hover:text-green-900 font-medium">Semua berita →</a>
            </div>
            <div class="mt-10 grid md:grid-cols-3 gap-6">
                @foreach ($news as $item)
                    <a href="{{ route('berita.show', $item->slug) }}" class="group rounded-xl bg-white border border-slate-200 overflow-hidden hover:shadow-lg transition">
                        @if ($item->cover_image)
                            <img src="{{ $item->cover_image }}" alt="{{ $item->title }}" class="h-48 w-full object-cover group-hover:scale-105 transition">
                        @else
                            <div class="h-48 w-full bg-gradient-to-br from-green-700 to-amber-400"></div>
                        @endif
                        <div class="p-5">
                            <div class="text-xs text-slate-500">{{ $item->published_at?->format('d M Y') }}</div>
                            <h3 class="mt-1 font-semibold text-green-800 group-hover:text-amber-600">{{ $item->title }}</h3>
                            <p class="mt-2 text-sm text-slate-600">{{ Str::limit($item->excerpt, 100) }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    @if ($gallery->count() > 0)
    <section class="py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex items-end justify-between flex-wrap gap-4">
                <h2 class="text-3xl font-bold text-green-800">Galeri</h2>
                <a href="{{ route('galeri') }}" class="text-green-700 hover:text-green-900 font-medium">Semua galeri →</a>
            </div>
            <div class="mt-8 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
                @foreach ($gallery as $g)
                    <div class="aspect-square rounded-lg overflow-hidden bg-slate-200">
                        <img src="{{ $g->image_url }}" alt="{{ $g->title }}" class="h-full w-full object-cover hover:scale-105 transition">
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <section class="py-16 bg-green-800 text-white">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold">Bergabunglah Bersama Kami</h2>
            <p class="mt-3 text-green-100">Daftarkan putra/putri Anda sekarang dan raih masa depan gemilang bersama {{ $profile->name }}.</p>
            <a href="{{ route('ppdb') }}" class="mt-8 inline-block px-8 py-3 rounded-md bg-amber-400 text-green-900 font-semibold hover:bg-amber-300">Daftar PPDB Online</a>
        </div>
    </section>
@endsection
