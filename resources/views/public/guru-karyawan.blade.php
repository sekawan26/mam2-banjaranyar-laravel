@extends('layouts.public')
@section('title', 'Guru & Karyawan')

@section('content')
    <section class="bg-green-700 text-white py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h1 class="text-4xl font-bold">Guru & Karyawan</h1>
            <p class="mt-2 text-green-100">Tenaga pendidik dan kependidikan {{ $profile->name }}.</p>
        </div>
    </section>

    <section class="py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold text-green-800">Guru</h2>
            <div class="mt-6 grid sm:grid-cols-2 md:grid-cols-3 gap-6">
                @foreach ($teachers as $t)
                    <div class="rounded-xl bg-white border border-slate-200 p-6 text-center hover:shadow-md transition">
                        @if ($t->photo)
                            <img src="{{ $t->photo }}" alt="{{ $t->name }}" class="mx-auto h-28 w-28 rounded-full object-cover">
                        @else
                            <div class="mx-auto h-28 w-28 rounded-full bg-gradient-to-br from-green-600 to-amber-400 flex items-center justify-center text-white text-3xl font-bold">{{ Str::substr($t->name, 0, 1) }}</div>
                        @endif
                        <h3 class="mt-4 font-semibold text-green-800">{{ $t->name }}</h3>
                        <p class="text-sm text-slate-600">{{ $t->position }}</p>
                        @if ($t->subject)<p class="text-xs text-amber-600 mt-1">{{ $t->subject }}</p>@endif
                    </div>
                @endforeach
            </div>

            <h2 class="mt-16 text-2xl font-bold text-green-800">Karyawan / Tenaga Kependidikan</h2>
            <div class="mt-6 grid sm:grid-cols-2 md:grid-cols-3 gap-6">
                @foreach ($staff as $s)
                    <div class="rounded-xl bg-white border border-slate-200 p-6 text-center hover:shadow-md transition">
                        @if ($s->photo)
                            <img src="{{ $s->photo }}" alt="{{ $s->name }}" class="mx-auto h-28 w-28 rounded-full object-cover">
                        @else
                            <div class="mx-auto h-28 w-28 rounded-full bg-gradient-to-br from-amber-500 to-green-700 flex items-center justify-center text-white text-3xl font-bold">{{ Str::substr($s->name, 0, 1) }}</div>
                        @endif
                        <h3 class="mt-4 font-semibold text-green-800">{{ $s->name }}</h3>
                        <p class="text-sm text-slate-600">{{ $s->position }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
