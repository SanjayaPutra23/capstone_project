<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 Akses Ditolak — {{ config('app.name', 'Gress Collection') }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-surface-tint text-brand-900 font-sans antialiased flex items-center justify-center p-6">
    <div class="max-w-md w-full rounded-[18px] bg-white border border-border-subtle p-8 sm:p-10 text-center shadow-[0_10px_24px_rgba(23,28,40,0.08)]">
        <div class="mx-auto size-14 rounded-2xl bg-rose-50 border border-rose-200 text-rose-600 flex items-center justify-center font-display font-extrabold text-xl">
            403
        </div>

        <p class="mt-5 text-[11px] font-bold uppercase tracking-[1.76px] text-primary-600">OTORISASI SISTEM</p>
        <h1 class="mt-2 font-display text-2xl font-semibold text-brand-900">Akses Tidak Diizinkan</h1>
        <p class="mt-2.5 text-[13.5px] leading-relaxed text-brand-400">
            {{ $exception->getMessage() ?: 'Maaf, peran akun Anda tidak memiliki hak akses untuk membuka halaman ini.' }}
        </p>

        <div class="mt-7 flex flex-col sm:flex-row items-center justify-center gap-3">
            @auth
                <a
                    href="{{ route(auth()->user()->dashboardRouteName()) }}"
                    class="w-full sm:w-auto inline-flex items-center justify-center min-h-[44px] px-5 rounded-[10px] bg-primary-600 text-white text-[13.5px] font-semibold shadow-[0_8px_14px_rgba(36,87,214,0.3)] hover:bg-primary-700 transition"
                >
                    Kembali ke Dasbor Saya
                </a>
            @endauth
            <a
                href="{{ route('home') }}"
                class="w-full sm:w-auto inline-flex items-center justify-center min-h-[44px] px-5 rounded-[10px] border border-border-subtle text-[13.5px] font-semibold text-brand-600 hover:bg-slate-50 transition"
            >
                Ke Beranda Utama
            </a>
        </div>
    </div>
</body>
</html>
