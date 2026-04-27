@extends('layouts.public')
@section('title', 'Galeri')

@section('content')
    <section class="bg-green-700 text-white py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h1 class="text-4xl font-bold">Galeri</h1>
            <p class="mt-2 text-green-100">Momen dan kegiatan di {{ $profile->name }}.</p>
        </div>
    </section>

    <section class="py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                @forelse ($items as $g)
                    <figure class="rounded-xl overflow-hidden bg-slate-100 group">
                        <img src="{{ $g->image_url }}" alt="{{ $g->title }}" class="h-56 w-full object-cover group-hover:scale-105 transition">
                        <figcaption class="p-3">
                            <div class="font-semibold text-green-800">{{ $g->title }}</div>
                            @if ($g->caption)<div class="text-xs text-slate-600 mt-1">{{ $g->caption }}</div>@endif
                        </figcaption>
                    </figure>
                @empty
                    <p class="col-span-full text-slate-600">Belum ada galeri.</p>
                @endforelse
            </div>
            <div class="mt-10">{{ $items->links() }}</div>
        </div>
    </section>
@endsection
