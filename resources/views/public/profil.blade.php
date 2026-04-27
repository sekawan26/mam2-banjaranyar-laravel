@extends('layouts.public')
@section('title', 'Profil Sekolah')

@section('content')
    <section class="bg-green-700 text-white py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h1 class="text-4xl font-bold">Profil Sekolah</h1>
            <p class="mt-2 text-green-100">Mengenal lebih dekat {{ $profile->name }}.</p>
        </div>
    </section>

    <section class="py-16">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="grid md:grid-cols-2 gap-8">
                <div class="rounded-xl border-l-4 border-green-600 bg-slate-50 p-6">
                    <h2 class="text-2xl font-bold text-green-800">Visi</h2>
                    <p class="mt-3 text-slate-700 whitespace-pre-line">{{ $profile->vision }}</p>
                </div>
                <div class="rounded-xl border-l-4 border-amber-500 bg-slate-50 p-6">
                    <h2 class="text-2xl font-bold text-green-800">Misi</h2>
                    <p class="mt-3 text-slate-700 whitespace-pre-line">{{ $profile->mission }}</p>
                </div>
            </div>

            <div>
                <h2 class="text-2xl font-bold text-green-800">Sejarah</h2>
                <p class="mt-3 text-slate-700 whitespace-pre-line leading-relaxed">{{ $profile->history }}</p>
            </div>

            <div class="rounded-xl bg-green-50 p-6">
                <h2 class="text-2xl font-bold text-green-800">Informasi Kontak</h2>
                <dl class="mt-4 grid sm:grid-cols-2 gap-4 text-slate-700">
                    <div>
                        <dt class="font-semibold">Alamat</dt>
                        <dd class="whitespace-pre-line">{{ $profile->address }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold">Telepon</dt>
                        <dd>{{ $profile->phone }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold">Email</dt>
                        <dd>{{ $profile->email }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </section>
@endsection
