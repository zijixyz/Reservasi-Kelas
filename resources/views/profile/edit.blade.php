@extends('layouts.dashboard')

@section('title', 'Edit Profil')

@section('content')
    <div class="mx-auto max-w-4xl">
        <a href="{{ route('home') }}"
            class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-slate-800">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
            Kembali ke dashboard
        </a>

        <div class="mt-4 flex flex-col gap-1">
            <p class="text-sm font-medium text-indigo-600">Profil Saya</p>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Edit Profil</h1>
            <p class="mt-1 text-sm text-slate-500">Ubah nama dan deskripsi akun Anda.</p>
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-3">
            <form method="POST" action="{{ route('profile.update') }}"
                class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-2">
                @csrf
                @method('PUT')

                <div class="space-y-5">
                    <div>
                        <label for="name" class="block text-sm font-semibold text-slate-700">Nama</label>
                        <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}"
                            autocomplete="name" required
                            class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10">
                        @error('name')
                            <p class="mt-1.5 text-sm font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="deskripsi" class="block text-sm font-semibold text-slate-700">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi" rows="5"
                            placeholder="Ceritakan singkat tentang Anda, organisasi, atau keperluan reservasi."
                            class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10">{{ old('deskripsi', $user->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <p class="mt-1.5 text-sm font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1.5 text-xs text-slate-400">Opsional, maksimal 1000 karakter.</p>
                    </div>
                </div>

                <div class="mt-6 flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:items-center sm:justify-end">
                    <a href="{{ route('home') }}"
                        class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
                        Batal
                    </a>
                    <button type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus-visible:ring-4 focus-visible:ring-indigo-500/30">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                        Simpan Perubahan
                    </button>
                </div>
            </form>

            <aside class="h-fit rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-full bg-indigo-100 text-sm font-bold text-indigo-700">
                        {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold text-slate-900">{{ $user->name }}</p>
                        <p class="text-xs text-slate-500">{{ '@'.$user->username }}</p>
                    </div>
                </div>

                <dl class="mt-5 space-y-3 text-sm">
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Email</dt>
                        <dd class="mt-0.5 break-all font-medium text-slate-800">{{ $user->email }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Role</dt>
                        <dd class="mt-0.5 font-medium text-slate-800">{{ ucfirst($user->role) }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">NIM</dt>
                        <dd class="mt-0.5 font-medium text-slate-800">{{ $user->nim ?: '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Organisasi</dt>
                        <dd class="mt-0.5 font-medium text-slate-800">{{ $user->organisasi ?: '-' }}</dd>
                    </div>
                </dl>
            </aside>
        </div>
    </div>
@endsection
