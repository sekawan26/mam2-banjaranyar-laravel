@extends('layouts.public')
@section('title', 'Kontak')

@section('content')
    <section class="bg-green-700 text-white py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h1 class="text-4xl font-bold">Hubungi Kami</h1>
            <p class="mt-2 text-green-100">Sampaikan pertanyaan atau masukan Anda.</p>
        </div>
    </section>

    <section class="py-12">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 grid md:grid-cols-2 gap-10">
            <div>
                <h2 class="text-xl font-bold text-green-800">Informasi Kontak</h2>
                <dl class="mt-4 space-y-3 text-slate-700">
                    <div>
                        <dt class="font-semibold text-green-800">Alamat</dt>
                        <dd class="whitespace-pre-line">{{ $profile->address }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-green-800">Telepon</dt>
                        <dd>{{ $profile->phone }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-green-800">Email</dt>
                        <dd>{{ $profile->email }}</dd>
                    </div>
                </dl>
            </div>

            <div class="rounded-xl bg-white border border-slate-200 p-6 md:p-8">
                @if (session('success'))
                    <div class="mb-4 rounded-md bg-green-50 border border-green-200 p-3 text-sm text-green-700">{{ session('success') }}</div>
                @endif
                @if ($errors->any())
                    <div class="mb-4 rounded-md bg-red-50 border border-red-200 p-3 text-sm text-red-700">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                        </ul>
                    </div>
                @endif
                <form method="POST" action="{{ route('kontak.submit') }}" class="space-y-4">
                    @csrf
                    <label class="block">
                        <span class="text-sm font-medium">Nama *</span>
                        <input name="name" value="{{ old('name') }}" required class="mt-1 block w-full rounded-md border-slate-300 focus:border-green-500 focus:ring-green-500">
                    </label>
                    <label class="block">
                        <span class="text-sm font-medium">Email *</span>
                        <input type="email" name="email" value="{{ old('email') }}" required class="mt-1 block w-full rounded-md border-slate-300 focus:border-green-500 focus:ring-green-500">
                    </label>
                    <label class="block">
                        <span class="text-sm font-medium">Subjek *</span>
                        <input name="subject" value="{{ old('subject') }}" required class="mt-1 block w-full rounded-md border-slate-300 focus:border-green-500 focus:ring-green-500">
                    </label>
                    <label class="block">
                        <span class="text-sm font-medium">Pesan *</span>
                        <textarea name="content" rows="5" required class="mt-1 block w-full rounded-md border-slate-300 focus:border-green-500 focus:ring-green-500">{{ old('content') }}</textarea>
                    </label>
                    <button type="submit" class="w-full py-3 rounded-md bg-green-700 text-white font-semibold hover:bg-green-800 transition">Kirim Pesan</button>
                </form>
            </div>
        </div>
    </section>
@endsection
