@extends('layouts.public')
@section('title', 'PPDB Online')

@section('content')
    <section class="bg-green-700 text-white py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h1 class="text-4xl font-bold">Pendaftaran Peserta Didik Baru</h1>
            <p class="mt-2 text-green-100">Daftar online ke {{ $profile->name }}.</p>
        </div>
    </section>

    <section class="py-12">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            @if (session('admission'))
                @php($adm = session('admission'))
                <div class="rounded-xl bg-green-50 border border-green-200 p-8 text-center">
                    <div class="text-5xl">🎉</div>
                    <h2 class="mt-3 text-2xl font-bold text-green-800">Pendaftaran Berhasil!</h2>
                    <p class="mt-2 text-slate-700">Terima kasih, <strong>{{ $adm['full_name'] }}</strong>. Data Anda sudah kami terima.</p>
                    <div class="mt-4 inline-block rounded-lg bg-white border border-green-300 px-6 py-3">
                        <div class="text-xs text-slate-500">Nomor Pendaftaran</div>
                        <div class="text-xl font-bold text-green-800 font-mono">{{ $adm['registration_no'] }}</div>
                    </div>
                    <p class="mt-4 text-sm text-slate-600">Simpan nomor pendaftaran ini. Status akan diinformasikan melalui nomor HP yang Anda daftarkan.</p>
                    <a href="{{ route('ppdb') }}" class="mt-6 inline-block text-green-700 hover:text-green-900">Daftar lagi →</a>
                </div>
            @else
                <div class="rounded-xl bg-white border border-slate-200 p-6 md:p-8">
                    <div class="mb-6">
                        <h2 class="text-xl font-bold text-green-800">Persyaratan</h2>
                        <ul class="mt-2 list-disc list-inside text-sm text-slate-700 space-y-1">
                            <li>Lulusan SMP/MTs sederajat</li>
                            <li>Mengisi formulir pendaftaran online</li>
                            <li>Mengikuti seleksi administrasi dan wawancara</li>
                        </ul>
                    </div>

                    @if ($errors->any())
                        <div class="mb-4 rounded-md bg-red-50 border border-red-200 p-3 text-sm text-red-700">
                            <ul class="list-disc list-inside">
                                @foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('ppdb.submit') }}" class="space-y-4">
                        @csrf
                        <div class="grid sm:grid-cols-2 gap-4">
                            <label class="block">
                                <span class="text-sm font-medium">Nama Lengkap *</span>
                                <input name="full_name" value="{{ old('full_name') }}" required class="mt-1 block w-full rounded-md border-slate-300 focus:border-green-500 focus:ring-green-500">
                            </label>
                            <label class="block">
                                <span class="text-sm font-medium">Jenis Kelamin *</span>
                                <select name="gender" required class="mt-1 block w-full rounded-md border-slate-300 focus:border-green-500 focus:ring-green-500">
                                    <option value="">Pilih...</option>
                                    <option value="L" @selected(old('gender')=='L')>Laki-laki</option>
                                    <option value="P" @selected(old('gender')=='P')>Perempuan</option>
                                </select>
                            </label>
                            <label class="block">
                                <span class="text-sm font-medium">Tempat Lahir</span>
                                <input name="birth_place" value="{{ old('birth_place') }}" class="mt-1 block w-full rounded-md border-slate-300 focus:border-green-500 focus:ring-green-500">
                            </label>
                            <label class="block">
                                <span class="text-sm font-medium">Tanggal Lahir</span>
                                <input type="date" name="birth_date" value="{{ old('birth_date') }}" class="mt-1 block w-full rounded-md border-slate-300 focus:border-green-500 focus:ring-green-500">
                            </label>
                            <label class="block sm:col-span-2">
                                <span class="text-sm font-medium">Alamat *</span>
                                <textarea name="address" rows="2" required class="mt-1 block w-full rounded-md border-slate-300 focus:border-green-500 focus:ring-green-500">{{ old('address') }}</textarea>
                            </label>
                            <label class="block">
                                <span class="text-sm font-medium">No. HP *</span>
                                <input name="phone" value="{{ old('phone') }}" required class="mt-1 block w-full rounded-md border-slate-300 focus:border-green-500 focus:ring-green-500">
                            </label>
                            <label class="block">
                                <span class="text-sm font-medium">Email</span>
                                <input type="email" name="email" value="{{ old('email') }}" class="mt-1 block w-full rounded-md border-slate-300 focus:border-green-500 focus:ring-green-500">
                            </label>
                            <label class="block sm:col-span-2">
                                <span class="text-sm font-medium">Asal SMP/MTs *</span>
                                <input name="previous_school" value="{{ old('previous_school') }}" required class="mt-1 block w-full rounded-md border-slate-300 focus:border-green-500 focus:ring-green-500">
                            </label>
                            <label class="block">
                                <span class="text-sm font-medium">Nama Orang Tua/Wali *</span>
                                <input name="parent_name" value="{{ old('parent_name') }}" required class="mt-1 block w-full rounded-md border-slate-300 focus:border-green-500 focus:ring-green-500">
                            </label>
                            <label class="block">
                                <span class="text-sm font-medium">No. HP Orang Tua *</span>
                                <input name="parent_phone" value="{{ old('parent_phone') }}" required class="mt-1 block w-full rounded-md border-slate-300 focus:border-green-500 focus:ring-green-500">
                            </label>
                            <label class="block sm:col-span-2">
                                <span class="text-sm font-medium">Pilihan Program *</span>
                                <select name="program_choice" required class="mt-1 block w-full rounded-md border-slate-300 focus:border-green-500 focus:ring-green-500">
                                    <option value="">Pilih...</option>
                                    <option value="MIPA" @selected(old('program_choice')=='MIPA')>MIPA</option>
                                    <option value="IPS" @selected(old('program_choice')=='IPS')>IPS</option>
                                    <option value="KEAGAMAAN" @selected(old('program_choice')=='KEAGAMAAN')>Keagamaan</option>
                                </select>
                            </label>
                            <label class="block sm:col-span-2">
                                <span class="text-sm font-medium">Catatan (opsional)</span>
                                <textarea name="notes" rows="2" class="mt-1 block w-full rounded-md border-slate-300 focus:border-green-500 focus:ring-green-500">{{ old('notes') }}</textarea>
                            </label>
                        </div>
                        <button type="submit" class="w-full py-3 rounded-md bg-green-700 text-white font-semibold hover:bg-green-800 transition">Kirim Pendaftaran</button>
                    </form>
                </div>
            @endif
        </div>
    </section>
@endsection
