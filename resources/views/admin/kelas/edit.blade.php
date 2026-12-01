@extends('layouts.dashboard')

@section('title', 'Edit Kelas')

@section('content')
    <div class="mx-auto max-w-2xl">
        <a href="{{ route('admin.kelas.index') }}" class="text-sm font-semibold text-slate-500 hover:text-slate-800">&larr; Kembali</a>
        <h1 class="mt-4 text-2xl font-bold text-slate-900">Edit Kelas: {{ $kelas->nama_kelas }}</h1>

        <form method="POST" action="{{ route('admin.kelas.update', $kelas->id_kelas) }}" class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm space-y-5">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-semibold text-slate-700">Nama Kelas</label>
                <input name="nama_kelas" value="{{ old('nama_kelas', $kelas->nama_kelas) }}" required class="mt-1.5 w-full rounded-xl border border-slate-300 p-2.5 text-sm">
                @error('nama_kelas') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700">Kapasitas (Orang)</label>
                <input name="kapasitas" type="number" value="{{ old('kapasitas', $kelas->kapasitas) }}" required class="mt-1.5 w-full rounded-xl border border-slate-300 p-2.5 text-sm">
                @error('kapasitas') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700">Fasilitas</label>
                <textarea name="fasilitas" class="mt-1.5 w-full rounded-xl border border-slate-300 p-2.5 text-sm">{{ old('fasilitas', $kelas->fasilitas) }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-semibold text-slate-700">Status</label>
                <select name="status" required class="mt-1.5 w-full rounded-xl border border-slate-300 p-2.5 text-sm">
                    <option value="tersedia" {{ old('status', $kelas->status) == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="tidak tersedia" {{ old('status', $kelas->status) == 'tidak tersedia' ? 'selected' : '' }}>Tidak Tersedia</option>
                </select>
            </div>
            <button type="submit" class="w-full rounded-xl bg-indigo-600 px-4 py-2.5 font-semibold text-white hover:bg-indigo-700">Perbarui Kelas</button>
        </form>
    </div>
@endsection
