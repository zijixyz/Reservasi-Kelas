@extends('layouts.dashboard')

@section('title', 'Buat Laporan Reservasi')

@section('content')
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('user.dashboard') }}"
            class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-slate-800">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
            Kembali ke dashboard
        </a>

        <div class="mt-4 flex flex-col gap-1">
            <p class="text-sm font-medium text-emerald-600">Reservasi Ruangan</p>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Buat Laporan Reservasi</h1>
            <p class="mt-1 text-sm text-slate-500">
                Lengkapi data berikut untuk mengajukan peminjaman ruangan.
            </p>
        </div>

        <div class="mt-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-5">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-emerald-600">Ruangan dipilih</p>
                    <p class="mt-1 text-xl font-bold text-emerald-900">{{ $kelas->nama_kelas }}</p>
                    <p class="mt-1 text-sm text-emerald-700">
                        Kapasitas {{ $kelas->kapasitas }} orang
                        @if ($kelas->fasilitas)
                            &middot; {{ $kelas->fasilitas }}
                        @endif
                    </p>
                </div>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-white px-3 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                    {{ ucfirst($kelas->status) }}
                </span>
            </div>
        </div>

        <form method="POST" action="{{ route('peminjaman.store', $kelas) }}"
            class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf

            <div class="space-y-5">
                <div>
                    <label for="nama" class="block text-sm font-semibold text-slate-700">Nama</label>
                    <input id="nama" name="nama" type="text" value="{{ old('nama', auth()->user()->name) }}"
                        autocomplete="name" required
                        class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10">
                    @error('nama')
                        <p class="mt-1.5 text-sm font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="nim" class="block text-sm font-semibold text-slate-700">NIM</label>
                    <input id="nim" name="nim" type="text" value="{{ old('nim') }}"
                        inputmode="numeric" required
                        class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10">
                    @error('nim')
                        <p class="mt-1.5 text-sm font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="tanggal" class="block text-sm font-semibold text-slate-700">Tanggal Peminjaman</label>
                        <input id="tanggal" name="tanggal" type="date" value="{{ old('tanggal') }}" required
                            class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10">
                        @error('tanggal')
                            <p class="mt-1.5 text-sm font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="jam_mulai" class="block text-sm font-semibold text-slate-700">Jam Mulai</label>
                            <input id="jam_mulai" name="jam_mulai" type="time" value="{{ old('jam_mulai') }}" required
                                class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10">
                            @error('jam_mulai')
                                <p class="mt-1.5 text-sm font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="jam_selesai" class="block text-sm font-semibold text-slate-700">Jam Selesai</label>
                            <input id="jam_selesai" name="jam_selesai" type="time" value="{{ old('jam_selesai') }}" required
                                class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10">
                            @error('jam_selesai')
                                <p class="mt-1.5 text-sm font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <div>
                    <label for="tujuan" class="block text-sm font-semibold text-slate-700">Tujuan Reservasi</label>
                    <textarea id="tujuan" name="tujuan" rows="4" required
                        class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10">{{ old('tujuan') }}</textarea>
                    @error('tujuan')
                        <p class="mt-1.5 text-sm font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-6 flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:items-center sm:justify-end">
                <a href="{{ route('user.dashboard') }}"
                    class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
                    Batal
                </a>
                <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus-visible:ring-4 focus-visible:ring-emerald-500/30">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                    Kirim Laporan Reservasi
                </button>
            </div>
        </form>
    </div>
@endsection
