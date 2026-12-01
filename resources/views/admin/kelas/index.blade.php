@extends('layouts.dashboard')

@section('title', 'Kelola Kelas')

@section('content')
    <div class="flex flex-col gap-1">
        <p class="text-sm font-medium text-indigo-600">Manajemen</p>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Kelola Ruang Kelas</h1>
        <p class="mt-1 text-sm text-slate-500">Tambah, edit, atau hapus data ruangan.</p>
    </div>

    @if(session('status'))
        <div class="mt-4 rounded-xl bg-emerald-50 p-4 text-sm font-medium text-emerald-700 ring-1 ring-emerald-200">
            {{ session('status') }}
        </div>
    @endif

    <div class="mt-6 flex justify-end">
        <a href="{{ route('admin.kelas.create') }}" class="rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">
            + Tambah Kelas Baru
        </a>
    </div>

    <div class="mt-4 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50/70 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-6 py-3">Nama Kelas</th>
                    <th class="px-6 py-3">Kapasitas</th>
                    <th class="px-6 py-3">Fasilitas</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($kelas as $k)
                    <tr>
                        <td class="px-6 py-4 font-semibold text-slate-900">{{ $k->nama_kelas }}</td>
                        <td class="px-6 py-4 text-slate-600">{{ $k->kapasitas }} orang</td>
                        <td class="px-6 py-4 text-slate-600">{{ $k->fasilitas ?: '-' }}</td>
                        <td class="px-6 py-4">
                            <span @class([
                                'inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold ring-1',
                                'bg-emerald-50 text-emerald-700 ring-emerald-200' => $k->status === 'tersedia',
                                'bg-rose-50 text-rose-700 ring-rose-200' => $k->status !== 'tersedia',
                            ])>{{ ucfirst($k->status) }}</span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.kelas.edit', $k->id_kelas) }}" class="text-indigo-600 hover:text-indigo-900 font-medium text-xs mr-3">Edit</a>
                            <form action="{{ route('admin.kelas.destroy', $k->id_kelas) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus kelas ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:text-rose-900 font-medium text-xs">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-6 py-8 text-center text-slate-500">Belum ada data kelas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
