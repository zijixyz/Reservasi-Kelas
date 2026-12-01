@extends('layouts.dashboard')

@section('title', 'Dashboard Mahasiswa')

@section('content')
    <div class="flex flex-col gap-1">
        <p class="text-sm font-medium text-emerald-600">Dashboard Mahasiswa</p>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
            Halo, {{ auth()->user()->name }} 👋
        </h1>
    </div>

    <div class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @php
            $cards = [
                ['label' => 'Peminjaman Saya', 'value' => $totalPeminjaman, 'color' => 'indigo'],
                ['label' => 'Menunggu', 'value' => $totalMenunggu, 'color' => 'amber'],
                ['label' => 'Disetujui', 'value' => $totalDisetujui, 'color' => 'emerald'],
                ['label' => 'Kelas Tersedia', 'value' => $totalKelas, 'color' => 'violet'],
            ];
        @endphp

        @foreach ($cards as $card)
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:shadow-md">
                <p class="text-sm font-medium text-slate-500">{{ $card['label'] }}</p>
                <p @class([
                    'mt-2 text-3xl font-bold tracking-tight',
                    'text-indigo-600' => $card['color'] === 'indigo',
                    'text-amber-600' => $card['color'] === 'amber',
                    'text-emerald-600' => $card['color'] === 'emerald',
                    'text-violet-600' => $card['color'] === 'violet',
                ])>{{ $card['value'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-8">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h2 class="text-lg font-semibold tracking-tight text-slate-900">Ruangan Tersedia</h2>
                <p class="mt-1 text-sm text-slate-500">Pilih ruangan, lalu klik tombol Reservasi Ruangan.</p>
            </div>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-white px-3 py-1 text-xs font-semibold text-slate-600 ring-1 ring-slate-200">
                {{ $kelas->where('status', 'tersedia')->count() }} ruangan tersedia
            </span>
        </div>

        <div class="mt-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @forelse ($kelas as $room)
                <div class="flex flex-col rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:shadow-md">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Ruang</p>
                            <h3 class="mt-1 text-lg font-bold tracking-tight text-slate-900">{{ $room->nama_kelas }}</h3>
                        </div>
                        <span @class([
                            'inline-flex shrink-0 items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold ring-1',
                            'bg-emerald-50 text-emerald-700 ring-emerald-200' => $room->status === 'tersedia',
                            'bg-rose-50 text-rose-700 ring-rose-200' => $room->status !== 'tersedia',
                        ])>
                            <span @class([
                                'h-1.5 w-1.5 rounded-full',
                                'bg-emerald-500' => $room->status === 'tersedia',
                                'bg-rose-500' => $room->status !== 'tersedia',
                            ])></span>
                            {{ ucfirst($room->status) }}
                        </span>
                    </div>

                    <dl class="mt-4 space-y-2 text-sm">
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-slate-500">Kapasitas</dt>
                            <dd class="font-medium text-slate-800">{{ $room->kapasitas }} orang</dd>
                        </div>
                        <div>
                            <dt class="text-slate-500">Fasilitas</dt>
                            <dd class="mt-0.5 text-slate-700">{{ $room->fasilitas ?: '-' }}</dd>
                        </div>
                    </dl>

                    <div class="mt-auto pt-5">
                        @if ($room->status === 'tersedia')
                            <a href="{{ route('peminjaman.create', $room) }}"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-3 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus-visible:ring-4 focus-visible:ring-emerald-500/30">
                                Reservasi Ruangan
                            </a>
                        @else
                            <span class="inline-flex w-full cursor-not-allowed items-center justify-center rounded-xl bg-slate-100 px-3 py-2.5 text-sm font-semibold text-slate-400">
                                Tidak tersedia
                            </span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-6 text-sm text-slate-500 sm:col-span-2 xl:col-span-4">
                    Belum ada data ruangan.
                </div>
            @endforelse
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-2">
            <h2 class="text-base font-semibold text-slate-900">Selamat datang di portal reservasi</h2>
            <p class="mt-2 text-sm leading-relaxed text-slate-500">
                Di sini Anda dapat mengajukan peminjaman ruang kelas dan memantau status
                pengajuan yang telah dikirim.
            </p>

            <div class="mt-6 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </span>
                <div>
                    <p class="text-sm font-semibold text-emerald-800">Siap mengajukan reservasi</p>
                    <p class="mt-0.5 text-sm text-emerald-700">
                        Pilih ruangan pada bagian <span class="font-semibold">Ruangan Tersedia</span>, lalu isi
                        laporan reservasi dengan Nama, NIM, dan tujuan peminjaman.
                    </p>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-base font-semibold text-slate-900">Profil singkat</h2>

            <dl class="mt-4 space-y-3 text-sm">
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Nama</dt>
                    <dd class="mt-0.5 font-medium text-slate-800">{{ auth()->user()->name }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Username</dt>
                    <dd class="mt-0.5 font-medium text-slate-800">{{ auth()->user()->username }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Email</dt>
                    <dd class="mt-0.5 font-medium text-slate-800">{{ auth()->user()->email }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">NIM</dt>
                    <dd class="mt-0.5 font-medium text-slate-800">{{ auth()->user()->nim ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Organisasi</dt>
                    <dd class="mt-0.5 font-medium text-slate-800">{{ auth()->user()->organisasi ?? '-' }}</dd>
                </div>
                @if (auth()->user()->deskripsi)
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Deskripsi</dt>
                        <dd class="mt-0.5 leading-relaxed text-slate-800">{{ auth()->user()->deskripsi }}</dd>
                    </div>
                @endif
            </dl>
        </div>
    </div>

        <div class="mt-6 rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-6 py-4">
            <div>
                <h2 class="text-base font-semibold text-slate-900">Riwayat Reservasi</h2>
                <p class="mt-0.5 text-sm text-slate-500">Lima pengajuan terakhir Anda.</p>
            </div>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                {{ $riwayat->count() }} laporan
            </span>
        </div>

        @if ($riwayat->isEmpty())
            <p class="px-6 py-8 text-sm text-slate-500">
                Belum ada laporan reservasi. Silakan pilih ruangan pada bagian Ruangan Tersedia.
            </p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50/70 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-6 py-3">Ruangan</th>
                            <th class="px-6 py-3">Tujuan</th>
                            <th class="px-6 py-3">Tanggal</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3 text-right">Aksi</th> <!-- KOLOM BARU -->
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($riwayat as $item)
                            <tr class="align-top">
                                <td class="whitespace-nowrap px-6 py-4 font-semibold text-slate-900">
                                    {{ $item->kelas?->nama_kelas ?? '-' }}
                                </td>
                                <td class="max-w-md px-6 py-4 text-slate-600">{{ $item->keperluan }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-slate-500">
                                    {{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}
                                    <span class="block text-xs text-slate-400">{{ $item->jam_mulai }} - {{ $item->jam_selesai }}</span>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4">
                                    <span @class([
                                        'inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold ring-1',
                                        'bg-amber-50 text-amber-700 ring-amber-200' => $item->status === 'pending',
                                        'bg-emerald-50 text-emerald-700 ring-emerald-200' => $item->status === 'disetujui',
                                        'bg-rose-50 text-rose-700 ring-rose-200' => $item->status === 'ditolak',
                                        'bg-slate-100 text-slate-600 ring-slate-200' => $item->status === 'dibatalkan',
                                    ])>{{ ucfirst($item->status) }}</span>
                                </td>
                                <!-- BAGIAN TOMBOL BATALKAN -->
                                <td class="whitespace-nowrap px-6 py-4 text-right">
                                    @if ($item->status === 'pending')
                                        <form action="{{ route('mahasiswa.peminjaman.batal', $item->id_peminjaman) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan peminjaman ini?')" class="inline-block">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="rounded-lg bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700 ring-1 ring-rose-200 transition hover:bg-rose-100">
                                                Batalkan
                                            </button>
                                        </form>
                                    @elseif ($item->status === 'disetujui')
                                        <a href="{{ route('peminjaman.cetak', $item->id_peminjaman) }}" target="_blank" class="inline-block rounded-lg bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700 ring-1 ring-indigo-200 transition hover:bg-indigo-100">
                                            Cetak PDF
                                        </a>
                                    @else
                                        <span class="text-xs text-slate-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
