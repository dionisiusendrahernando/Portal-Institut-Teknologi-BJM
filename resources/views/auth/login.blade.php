<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#001535">
    <title>Masuk — Portal Institut Teknologi Banjarmasin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-surface-low px-4 py-10 text-ink">
    <main class="w-full max-w-md rounded-md border border-line bg-white p-6 sm:p-8">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
            <span class="flex h-11 w-11 items-center justify-center rounded border-b-4 border-gold bg-primary font-display text-sm font-bold text-white">ITB</span>
            <span class="font-display text-lg font-bold leading-tight text-primary">Portal ITBanjarmasin</span>
        </a>
        <p class="mt-8 text-xs font-bold uppercase tracking-[0.16em] text-secondary">Area pengelola</p>
        <h1 class="mt-2 font-display text-3xl font-bold text-primary">Masuk ke Portal</h1>
        <p class="mt-2 text-sm leading-6 text-muted">Gunakan akun admin atau editor yang telah diberikan.</p>

        @if (session('status'))
            <p class="mt-5 rounded border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</p>
        @endif

        <form method="POST" action="{{ route('login.store') }}" class="mt-7 space-y-5">
            @csrf
            <div>
                <label for="email" class="mb-1.5 block text-sm font-semibold text-ink">Alamat email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="w-full rounded border border-line px-3.5 py-3 text-sm outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/15 @error('email') border-red-500 @enderror">
                @error('email')<p class="mt-1.5 text-sm text-red-700">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="password" class="mb-1.5 block text-sm font-semibold text-ink">Kata sandi</label>
                <input id="password" name="password" type="password" required autocomplete="current-password" class="w-full rounded border border-line px-3.5 py-3 text-sm outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/15 @error('password') border-red-500 @enderror">
                @error('password')<p class="mt-1.5 text-sm text-red-700">{{ $message }}</p>@enderror
            </div>
            <label class="flex items-center gap-2 text-sm text-muted"><input type="checkbox" name="remember" value="1" class="rounded border-line text-primary focus:ring-primary"> Ingat saya</label>
            <button type="submit" class="w-full rounded bg-primary px-4 py-3 text-sm font-bold text-white transition hover:bg-primary-container">Masuk</button>
        </form>
        <a href="{{ route('home') }}" class="mt-6 inline-flex text-sm font-semibold text-primary hover:underline">← Kembali ke portal publik</a>
    </main>
</body>
</html>
