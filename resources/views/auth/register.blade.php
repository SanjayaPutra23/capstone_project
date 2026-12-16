<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Buat Akun Pelanggan — {{ config('app.name', 'Gress Collection') }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-surface-tint text-brand-900 font-sans antialiased">
    {{-- Figma Node 8:34693 — REGISTER Split AuthPage --}}
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-12">
        {{-- Left Visual Column (Node 8:34697) --}}
        <section class="hidden lg:flex lg:col-span-6 xl:col-span-7 relative bg-brand-900 overflow-hidden">
            <img
                src="{{ asset('images/figma/workshop-sablon.png') }}"
                alt="Workshop konveksi dan sablon Gress Collection"
                class="absolute inset-0 size-full object-cover"
            >
            <div class="absolute inset-0 bg-gradient-to-b from-[#171c28]/70 via-[#171c28]/75 to-[#171c28]/92"></div>

            <div class="relative z-10 flex flex-col justify-between p-12 xl:px-[72px] xl:py-[44px] w-full">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-[11px] w-fit">
                    <div
                        class="size-[38px] rounded-[9px] flex items-center justify-center font-display font-extrabold text-[20px] text-white shadow-[0_6px_10px_rgba(36,87,214,0.3)]"
                        style="background-image: linear-gradient(135deg, #173b8f 0%, #2457d6 100%);"
                    >
                        G
                    </div>
                    <div class="flex flex-col">
                        <span class="font-display font-bold text-[13.5px] leading-[15px] tracking-[1.08px] text-white">GRESS COLLECTION</span>
                        <span class="font-sans font-semibold text-[9px] leading-[11px] tracking-[2.16px] text-[#a3a3a3] mt-0.5">KAOS &amp; SABLON</span>
                    </div>
                </a>

                <div class="max-w-[612px] space-y-4">
                    <div class="inline-flex items-center gap-2.5">
                        <span class="h-[2px] w-6 rounded bg-primary-600"></span>
                        <span class="text-[11px] font-bold tracking-[1.76px] uppercase text-primary-300">SISTEM BISNIS TERINTEGRASI</span>
                    </div>
                    <h1 class="font-display font-semibold text-4xl xl:text-[48px] xl:leading-[53px] tracking-[-1.2px] text-white">
                        Setiap Ide, Kami Wujudkan Menjadi Karya.
                    </h1>
                    <p class="text-[15px] leading-[26px] text-[#d4d4d0] max-w-[520px]">
                        Satu ruang terpadu untuk berbelanja produk, mengajukan pesanan custom, memantau produksi workshop, dan mengelola operasional Gress Collection.
                    </p>
                </div>

                <p class="text-[11px] tracking-[1.76px] text-[#a3a3a3] uppercase">
                    KONVEKSI &bull; SABLON &bull; BORDIR &bull; PERCETAKAN &mdash; CIREBON
                </p>
            </div>
        </section>

        {{-- Right Register Form Column (Node 8:34729) --}}
        <section class="lg:col-span-6 xl:col-span-5 relative flex flex-col justify-center items-center px-4 sm:px-8 py-12 bg-surface-tint">
            <a
                href="{{ route('home') }}"
                class="self-start sm:absolute sm:left-9 sm:top-7 mb-6 sm:mb-0 inline-flex items-center gap-2 text-[13px] font-semibold text-brand-500 hover:text-brand-900 transition"
            >
                <span>&larr;</span>
                <span>Kembali ke Beranda</span>
            </a>

            <div class="w-full max-w-[460px] rounded-[18px] bg-white border border-border-subtle p-7 sm:p-9 shadow-[0_10px_24px_rgba(23,28,40,0.08)]">
                <div class="inline-flex items-center gap-2.5">
                    <span class="h-[2px] w-6 rounded bg-primary-600"></span>
                    <span class="text-[11px] font-bold tracking-[1.76px] uppercase text-primary-600">PENDAFTARAN PELANGGAN</span>
                </div>

                <h2 class="mt-2.5 font-display font-semibold text-[28px] leading-tight tracking-[-0.7px] text-brand-900">
                    Buat Akun Pelanggan
                </h2>
                <p class="mt-1.5 text-[13.5px] text-brand-400">
                    Daftar sebagai pelanggan untuk mulai berbelanja dan memantau pesanan custom.
                </p>

                @if ($errors->any())
                    <div class="mt-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-medium text-rose-800 space-y-1">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('register.store') }}" class="mt-6 space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="block text-[12.5px] font-semibold text-brand-500 mb-1.5">Nama Lengkap</label>
                        <input
                            id="name"
                            name="name"
                            type="text"
                            value="{{ old('name') }}"
                            required
                            autofocus
                            autocomplete="name"
                            placeholder="Masukkan nama lengkap"
                            class="w-full h-[43px] px-3.5 rounded-[9px] border {{ $errors->has('name') ? 'border-rose-400' : 'border-[#d0d5dd]' }} text-[13.5px] text-brand-900 placeholder:text-brand-900/45 focus:outline-none focus:border-primary-600"
                        >
                    </div>

                    <div>
                        <label for="email" class="block text-[12.5px] font-semibold text-brand-500 mb-1.5">Alamat Email</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            required
                            autocomplete="email"
                            placeholder="nama@email.com"
                            class="w-full h-[43px] px-3.5 rounded-[9px] border {{ $errors->has('email') ? 'border-rose-400' : 'border-[#d0d5dd]' }} text-[13.5px] text-brand-900 placeholder:text-brand-900/45 focus:outline-none focus:border-primary-600"
                        >
                    </div>

                    <div>
                        <label for="phone" class="block text-[12.5px] font-semibold text-brand-500 mb-1.5">Nomor Telepon</label>
                        <input
                            id="phone"
                            name="phone"
                            type="text"
                            value="{{ old('phone') }}"
                            autocomplete="tel"
                            placeholder="Contoh: 0812xxxxxxxx"
                            class="w-full h-[43px] px-3.5 rounded-[9px] border {{ $errors->has('phone') ? 'border-rose-400' : 'border-[#d0d5dd]' }} text-[13.5px] text-brand-900 placeholder:text-brand-900/45 focus:outline-none focus:border-primary-600"
                        >
                    </div>

                    <div>
                        <label for="password" class="block text-[12.5px] font-semibold text-brand-500 mb-1.5">Kata Sandi</label>
                        <div class="relative">
                            <input
                                id="password"
                                name="password"
                                type="password"
                                required
                                autocomplete="new-password"
                                placeholder="Minimal 8 karakter"
                                class="w-full h-[43px] pl-3.5 pr-20 rounded-[9px] border {{ $errors->has('password') ? 'border-rose-400' : 'border-[#d0d5dd]' }} text-[13.5px] text-brand-900 placeholder:text-brand-900/45 focus:outline-none focus:border-primary-600"
                            >
                            <button
                                type="button"
                                data-password-toggle="password"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-[12px] font-semibold text-primary-600 hover:text-primary-700"
                            >
                                Tampilkan
                            </button>
                        </div>
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-[12.5px] font-semibold text-brand-500 mb-1.5">Konfirmasi Kata Sandi</label>
                        <input
                            id="password_confirmation"
                            name="password_confirmation"
                            type="password"
                            required
                            autocomplete="new-password"
                            placeholder="Ulangi kata sandi"
                            class="w-full h-[43px] px-3.5 rounded-[9px] border border-[#d0d5dd] text-[13.5px] text-brand-900 placeholder:text-brand-900/45 focus:outline-none focus:border-primary-600"
                        >
                    </div>

                    <label class="flex items-center gap-2.5 pt-0.5 cursor-pointer">
                        <input
                            type="checkbox"
                            name="terms"
                            value="1"
                            checked
                            required
                            class="size-4 rounded border-slate-400 text-primary-600 focus:ring-primary-600"
                        >
                        <span class="text-[13px] text-brand-500">Saya menyetujui ketentuan layanan Gress Collection.</span>
                    </label>

                    <button
                        type="submit"
                        class="w-full min-h-[50px] px-6 rounded-[10px] bg-primary-600 text-white text-[14px] font-semibold shadow-[0_8px_14px_rgba(36,87,214,0.35)] hover:bg-primary-700 transition inline-flex items-center justify-center gap-2"
                    >
                        <span>Daftar Akun</span>
                        <span>&rarr;</span>
                    </button>
                </form>

                <p class="mt-5 text-center text-[13px] text-brand-400">
                    Sudah memiliki akun?
                    <a href="{{ route('login') }}" class="font-bold text-primary-600 hover:text-primary-700">Masuk di sini</a>
                </p>
            </div>
        </section>
    </div>
</body>
</html>
