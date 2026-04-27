@extends('layouts.public')
@section('title', 'Berita')

@section('content')
    <section class="bg-green-700 text-white py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h1 class="text-4xl font-bold">Berita & Informasi</h1>
            <p class="mt-2 text-green-100">Kabar terbaru dari {{ $profile->name }}.</p>
        </div>
    </section>

    <section class="py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-3 gap-6">
                @forelse ($news as $item)
                    <a href="{{ route('berita.show', $item->slug) }}" class="group rounded-xl bg-white border border-slate-200 overflow-hidden hover:shadow-lg transition">
                        @if ($item->cover_image)
                            <img src="{{ $item->cover_image }}" alt="{{ $item->title }}" class="h-48 w-full object-cover group-hover:scale-105 transition">
                        @else
                            <div class="h-48 w-full bg-gradient-to-br from-green-700 to-amber-400"></div>
                        @endif
                        <div class="p-5">
                            <div class="text-xs text-slate-500">{{ $item->published_at?->format('d M Y') }}</div>
                            <h3 class="mt-1 font-semibold text-green-800 group-hover:text-amber-600">{{ $item->title }}</h3>
                            <p class="mt-2 text-sm text-slate-600">{{ Str::limit($item->excerpt, 120) }}</p>
                        </div>
                    </a>
                @empty
                    <p class="text-slate-600">Belum ada berita yang dipublikasikan.</p>
                @endforelse
            </div>
            <div class="mt-10">{{ $news->links() }}</div>
        </div>
    </section>
@endsection
