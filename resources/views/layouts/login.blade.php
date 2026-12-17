<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk ke Akun Anda - Bukuku.id</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    class="min-h-screen md:h-screen md:overflow-hidden flex flex-col md:flex-row bg-[#F5F8FA] text-slate-800 font-['Plus_Jakarta_Sans',sans-serif]">

    <!-- KIRI: Area Informasi & Branding -->
    <div
        class="md:w-1/2 md:h-full bg-gradient-to-br from-[#FBF8F1] via-[#F4EFE4] to-[#E8F2F6] p-8 md:px-12 lg:px-16 lg:py-10 flex flex-col justify-between md:overflow-hidden relative">

        <!-- Ornamen Background Abstrak -->
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none opacity-50">
            <div class="absolute -top-20 -left-20 w-80 h-80 rounded-full bg-sky-200 blur-[100px] mix-blend-multiply">
            </div>
            <div class="absolute bottom-0 right-0 w-72 h-72 rounded-full bg-amber-200 blur-[100px] mix-blend-multiply">
            </div>
        </div>

        <div class="relative z-10">
            <!-- Logo -->
            <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5 text-slate-900 font-bold text-xl">
                <svg class="w-8 h-8 text-[#1D82B8]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2">
                    <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                    <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                    <path d="M12 7c-1.5-2-4-2-4 0 0 1.5 4 4 4 4s4-2.5 4-4c0-2-2.5-2-4 0z" fill="#1D82B8"
                        stroke="none" />
                </svg>
                <span>Bukuku.id</span>
            </a>

            <!-- Teks Utama -->
            <div class="mt-10 lg:mt-14 max-w-lg">
                <h1 class="text-4xl lg:text-[2.8rem] font-extrabold text-slate-900 leading-[1.15] tracking-tight">
                    Berbagi Buku,<br>
                    <span class="text-[#1D82B8]">Membuka Jendela</span><br>
                    Dunia.
                </h1>
                <p class="mt-4 text-slate-600 text-sm lg:text-[15px] leading-relaxed max-w-md">
                    Setiap buku yang kamu donasikan memberikan harapan dan masa depan baru bagi anak-anak di seluruh
                    nusantara.
                </p>

                <!-- Statistik -->
                <div class="mt-8 flex flex-wrap gap-4">
                    <div
                        class="bg-white/80 backdrop-blur-md border border-white/60 rounded-2xl px-5 py-3.5 flex items-center gap-4 shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
                        <div class="w-11 h-11 rounded-xl bg-sky-50 flex items-center justify-center text-[#1D82B8]">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path
                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                        <div>
                            <div class="font-extrabold text-slate-900 text-lg">150K+</div>
                            <div class="text-[11px] text-slate-500 font-semibold tracking-wide uppercase">Buku
                                Tersalurkan</div>
                        </div>
                    </div>

                    <div
                        class="bg-white/80 backdrop-blur-md border border-white/60 rounded-2xl px-5 py-3.5 flex items-center gap-4 shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
                        <div class="w-11 h-11 rounded-xl bg-sky-50 flex items-center justify-center text-[#1D82B8]">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <div>
                            <div class="font-extrabold text-slate-900 text-lg">480+</div>
                            <div class="text-[11px] text-slate-500 font-semibold tracking-wide uppercase">Taman Baca
                                Mitra</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Langkah Kebaikan -->
        <div class="relative z-10 mt-10 mb-2 hidden md:block max-w-md">
            <h3 class="text-sm font-bold text-slate-800 mb-4 tracking-wide">Bagaimana Cara Berdonasi?</h3>
            <div class="space-y-4">
                <div class="flex items-start gap-4">
                    <div
                        class="w-8 h-8 rounded-full bg-white border border-slate-200 text-[#1D82B8] flex items-center justify-center font-bold text-xs shrink-0 shadow-sm">
                        1</div>
                    <div>
                        <div class="text-sm font-bold text-slate-800">Kumpulkan Buku</div>
                        <div class="text-xs text-slate-500 mt-0.5">Pilih buku layak pakai dari rak bacaanmu.</div>
                    </div>
                </div>
                <div class="flex items-start gap-4">
                    <div
                        class="w-8 h-8 rounded-full bg-white border border-slate-200 text-[#1D82B8] flex items-center justify-center font-bold text-xs shrink-0 shadow-sm">
                        2</div>
                    <div>
                        <div class="text-sm font-bold text-slate-800">Ajukan Donasi</div>
                        <div class="text-xs text-slate-500 mt-0.5">Isi formulir pengiriman melalui dashboard.</div>
                    </div>
                </div>
                <div class="flex items-start gap-4">
                    <div
                        class="w-8 h-8 rounded-full bg-[#1D82B8] border border-[#1D82B8] text-white flex items-center justify-center font-bold text-xs shrink-0 shadow-sm">
                        3</div>
                    <div>
                        <div class="text-sm font-bold text-slate-800">Buku Tersalurkan</div>
                        <div class="text-xs text-slate-500 mt-0.5">Kurir kami akan mengantarkannya ke Taman Baca.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- KANAN: Area Form Login -->
    <div
        class="md:w-1/2 md:h-full flex flex-col justify-between p-6 sm:p-8 lg:px-14 lg:py-8 md:overflow-hidden relative bg-white md:bg-transparent">

        <!-- Card Login -->
        <div
            class="w-full max-w-[480px] mx-auto my-auto bg-white rounded-[2rem] border border-slate-200/70 shadow-[0_20px_50px_rgba(15,23,42,0.06)] p-7 sm:p-9 lg:p-10">
            <div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Masuk ke Akun Anda</h2>
                <p class="mt-2 text-sm text-slate-500 leading-relaxed">
                    Selamat datang kembali! Mari lanjutkan langkah kebaikanmu hari ini.
                </p>
            </div>

            <!-- TAMPILKAN PESAN SUKSES (JIKA BARU REGISTER) -->
            @if(session('success'))
                <div
                    class="mt-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm flex items-start gap-2">
                    <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <!-- TAMPILKAN ERROR (JIKA EMAIL/PASSWORD SALAH) -->
            @if($errors->any())
                <div
                    class="mt-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm flex items-start gap-2">
                    <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Form -->
            <form action="{{ route('login.process') }}" method="POST" class="mt-8 space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Email atau Nomor Telepon</label>
                    <div class="relative group">
                        <span
                            class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400 group-focus-within:text-[#1D82B8] transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </span>
                        <!-- value="{{ old('email') }}" agar email tidak hilang jika error -->
                        <input type="text" name="email" value="{{ old('email') }}" placeholder="contoh@email.com"
                            required
                            class="w-full pl-12 pr-4 py-3.5 text-sm bg-slate-50/70 border border-slate-200 rounded-xl placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-[#1D82B8] focus:ring-4 focus:ring-[#1D82B8]/10 transition">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Kata Sandi</label>
                    <div class="relative group">
                        <span
                            class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400 group-focus-within:text-[#1D82B8] transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </span>
                        <input type="password" name="password" id="loginPassword" placeholder="••••••••" required
                            class="w-full pl-12 pr-12 py-3.5 text-sm bg-slate-50/70 border border-slate-200 rounded-xl placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-[#1D82B8] focus:ring-4 focus:ring-[#1D82B8]/10 transition">
                        <button type="button" onclick="togglePass('loginPassword')"
                            class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between text-sm pt-1">
                    <label class="inline-flex items-center gap-2.5 cursor-pointer text-slate-600 select-none">
                        <input type="checkbox" name="remember" checked
                            class="w-4 h-4 rounded border-slate-300 text-[#1D82B8] focus:ring-[#1D82B8]">
                        <span>Ingat saya</span>
                    </label>
                    <a href="#"
                        class="font-semibold text-[#1D82B8] hover:text-[#126897] hover:underline transition">Lupa kata
                        sandi?</a>
                </div>

                <button type="submit"
                    class="w-full bg-[#167DB5] hover:bg-[#126897] active:scale-[0.99] text-white font-semibold text-sm py-3.5 px-5 rounded-xl flex items-center justify-center relative shadow-lg shadow-[#167DB5]/25 transition cursor-pointer mt-4 group">
                    <span>Masuk Sekarang</span>
                    <svg class="w-5 h-5 absolute right-5 transition-transform group-hover:translate-x-1" fill="none"
                        stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </button>
            </form>

            <p class="mt-8 pt-6 border-t border-slate-100 text-center text-sm text-slate-600">
                Belum punya akun? <a href="{{ url('/register') }}"
                    class="font-bold text-[#1D82B8] hover:text-[#126897] hover:underline transition">Daftar di sini</a>
            </p>
        </div>

        <!-- Footer Copyright -->
        <div class="w-full text-center pt-2">
            <p class="text-xs text-slate-400">
                © 2026 DonasiBuku.id. Semua Hak Dilindungi.
            </p>
        </div>
    </div>

    <script>
        function togglePass(id) {
            const input = document.getElementById(id);
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>
</body>

</html>