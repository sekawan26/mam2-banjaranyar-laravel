@extends('layouts.public')
@section('title', 'Program')

@section('content')
    <section class="bg-green-700 text-white py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h1 class="text-4xl font-bold">Program Pendidikan</h1>
            <p class="mt-2 text-green-100">Program unggulan untuk mencetak generasi Islami yang berprestasi.</p>
        </div>
    </section>

    <section class="py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 gap-6">
                @forelse ($programs as $program)
                    <div class="rounded-xl bg-white border border-slate-200 p-8 hover:shadow-lg transition">
                        <div class="text-5xl">{{ $program->icon }}</div>
                        <h3 class="mt-3 text-2xl font-bold text-green-800">{{ $program->name }}</h3>
                        <p class="mt-3 text-slate-700 whitespace-pre-line">{{ $program->description }}</p>
                    </div>
                @empty
                    <p class="text-slate-600">Belum ada program yang dipublikasikan.</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
