@extends('layouts.public')
@section('title', $item->title)

@section('content')
    <article class="py-12">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <a href="{{ route('berita.index') }}" class="text-green-700 hover:text-green-900 text-sm">← Semua berita</a>
            <h1 class="mt-4 text-3xl md:text-4xl font-bold text-green-800">{{ $item->title }}</h1>
            <div class="mt-2 text-sm text-slate-500">{{ $item->published_at?->format('d F Y') }}</div>
            @if ($item->cover_image)
                <img src="{{ $item->cover_image }}" alt="{{ $item->title }}" class="mt-6 w-full rounded-xl object-cover max-h-96">
            @endif
            <div class="prose prose-green mt-8 max-w-none">
                {!! $item->content !!}
            </div>
        </div>
    </article>

    @if ($related->count() > 0)
    <section class="py-12 bg-slate-50">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h2 class="text-xl font-bold text-green-800">Berita Lainnya</h2>
            <div class="mt-6 grid md:grid-cols-3 gap-6">
                @foreach ($related as $r)
                    <a href="{{ route('berita.show', $r->slug) }}" class="rounded-xl bg-white border border-slate-200 overflow-hidden hover:shadow-md transition">
                        @if ($r->cover_image)
                            <img src="{{ $r->cover_image }}" class="h-40 w-full object-cover">
                        @else
                            <div class="h-40 w-full bg-gradient-to-br from-green-700 to-amber-400"></div>
                        @endif
                        <div class="p-4">
                            <div class="text-xs text-slate-500">{{ $r->published_at?->format('d M Y') }}</div>
                            <h3 class="mt-1 font-semibold text-green-800">{{ $r->title }}</h3>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif
@endsection
