@extends(Auth::user()->role === 'admin' ? 'layout.admin' : 'layout.user')

@section('title', 'Ganti Password')

@section('content')
<div class="mx-auto max-w-2xl space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Ganti Password</h1>
        <p class="mt-1 text-sm text-slate-500">Masukkan password saat ini, lalu tentukan password baru.</p>
    </div>

    @if (session('success'))
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <ul class="list-disc space-y-1 pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('auth.akun.update') }}" method="POST" class="space-y-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf

        <div>
            <label for="current_password" class="mb-1.5 block text-sm font-medium text-slate-700">Password saat ini</label>
            <input id="current_password" name="current_password" type="password" required autocomplete="current-password"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
            @error('current_password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="new_password" class="mb-1.5 block text-sm font-medium text-slate-700">Password baru</label>
            <input id="new_password" name="new_password" type="password" required minlength="8" autocomplete="new-password"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
            <p class="mt-1 text-xs text-slate-500">Minimal 8 karakter.</p>
            @error('new_password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="new_password_confirmation" class="mb-1.5 block text-sm font-medium text-slate-700">Konfirmasi password baru</label>
            <input id="new_password_confirmation" name="new_password_confirmation" type="password" required minlength="8" autocomplete="new-password"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
        </div>

        <div class="flex justify-end">
            <button type="submit" class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                Simpan Password
            </button>
        </div>
    </form>
</div>
@endsection