<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Baru - Bukuku.id</title>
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
            <div class="mt-8 lg:mt-12 max-w-lg">
                <h1 class="text-3xl lg:text-[2.5rem] font-extrabold text-slate-900 leading-[1.15] tracking-tight">
                    Mulai Langkah Kecil,<br>
                    <span class="text-[#1D82B8]">Cerdaskan Bangsa.</span>
                </h1>
                <p class="mt-4 text-slate-600 text-sm lg:text-[15px] leading-relaxed max-w-md">
                    Bergabung bersama ribuan donatur lainnya untuk menyalurkan buku layak baca ke pelosok negeri.
                </p>

                <!-- Statistik -->
                <div class="mt-6 flex flex-wrap gap-4">
                    <div
                        class="bg-white/80 backdrop-blur-md border border-white/60 rounded-2xl px-4 py-3 flex items-center gap-3 shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
                        <div class="w-10 h-10 rounded-xl bg-sky-50 flex items-center justify-center text-[#1D82B8]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path
                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                        <div>
                            <div class="font-extrabold text-slate-900 text-base">150K+</div>
                            <div class="text-[11px] text-slate-500 font-semibold tracking-wide">Buku Tersalurkan</div>
                        </div>
                    </div>

                    <div
                        class="bg-white/80 backdrop-blur-md border border-white/60 rounded-2xl px-4 py-3 flex items-center gap-3 shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
                        <div class="w-10 h-10 rounded-xl bg-sky-50 flex items-center justify-center text-[#1D82B8]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <div>
                            <div class="font-extrabold text-slate-900 text-base">480+</div>
                            <div class="text-[11px] text-slate-500 font-semibold tracking-wide">Taman Baca Mitra</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- FITUR UTAMA (Menggantikan Keuntungan Bergabung) -->
        <div class="relative z-10 mt-8 mb-2 hidden md:block max-w-md">
            <h3 class="text-sm font-bold text-slate-800 mb-4 tracking-wide">Fitur Utama Platform</h3>
            <div class="space-y-4">
                <!-- Fitur 1 -->
                <div class="flex items-start gap-3">
                    <div
                        class="w-8 h-8 rounded-full bg-[#1D82B8]/10 text-[#1D82B8] flex items-center justify-center shrink-0 mt-0.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <div>
                        <div class="text-sm font-bold text-slate-800">Daftar Buku</div>
                        <div class="text-xs text-slate-500 mt-0.5">Posting buku pelajaran/kuliah yang ingin didonasikan
                            beserta statusnya.</div>
                    </div>
                </div>
                <!-- Fitur 2 -->
                <div class="flex items-start gap-3">
                    <div
                        class="w-8 h-8 rounded-full bg-[#1D82B8]/10 text-[#1D82B8] flex items-center justify-center shrink-0 mt-0.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                    </div>
                    <div>
                        <div class="text-sm font-bold text-slate-800">Permintaan Buku</div>
                        <div class="text-xs text-slate-500 mt-0.5">Ajukan klaim atau lihat kontak pemilik untuk
                            pengambilan buku.</div>
                    </div>
                </div>
                <!-- Fitur 3 -->
                <div class="flex items-start gap-3">
                    <div
                        class="w-8 h-8 rounded-full bg-[#1D82B8]/10 text-[#1D82B8] flex items-center justify-center shrink-0 mt-0.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                        </svg>
                    </div>
                    <div>
                        <div class="text-sm font-bold text-slate-800">Filter Kategori</div>
                        <div class="text-xs text-slate-500 mt-0.5">Pencarian mudah berdasarkan jenjang pendidikan atau
                            mata kuliah.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- KANAN: Area Form Register -->
    <div
        class="md:w-1/2 md:h-full flex flex-col justify-between p-6 sm:p-8 lg:px-14 lg:py-6 md:overflow-y-auto relative bg-white md:bg-transparent mt-14">
        <!-- Card Register -->
        <div
            class="w-full max-w-[500px] mx-auto my-auto bg-white rounded-3xl border border-slate-200/70 shadow-[0_20px_50px_rgba(15,23,42,0.06)] p-7 sm:p-8 lg:px-9 lg:py-8 mt-4">
            <div>
                <h2 class="text-2xl sm:text-[1.75rem] font-bold text-slate-900 tracking-tight">Buat Akun</h2>
                <p class="mt-1.5 text-sm text-slate-500 leading-relaxed">
                    Lengkapi data diri di bawah untuk mulai berdonasi buku.
                </p>
            </div>

            <!-- ACTION DIARAHKAN KE ROUTE REGISTER.PROCESS -->
            <form action="{{ route('register.process') }}" method="POST" class="mt-6 space-y-4">
                @csrf

                <!-- Nama Lengkap -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Lengkap</label>
                    <div class="relative group">
                        <span
                            class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400 group-focus-within:text-[#1D82B8] transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </span>
                        <!-- Tambahkan value="{{ old('name') }}" -->
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap"
                            required
                            class="w-full pl-11 pr-4 py-3 text-sm bg-slate-50/70 border border-slate-200 rounded-xl placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-[#1D82B8] focus:ring-4 focus:ring-[#1D82B8]/10 transition">
                    </div>
                    @error('name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Email</label>
                        <div class="relative group">
                            <span
                                class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 group-focus-within:text-[#1D82B8] transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </span>
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com"
                                required
                                class="w-full pl-10 pr-3 py-3 text-sm bg-slate-50/70 border border-slate-200 rounded-xl placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-[#1D82B8] focus:ring-4 focus:ring-[#1D82B8]/10 transition">
                        </div>
                        @error('email') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <!-- No Telepon -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">No. Telepon</label>
                        <div class="relative group">
                            <span
                                class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 group-focus-within:text-[#1D82B8] transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                            </span>
                            <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="0812xxxx" required
                                class="w-full pl-10 pr-3 py-3 text-sm bg-slate-50/70 border border-slate-200 rounded-xl placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-[#1D82B8] focus:ring-4 focus:ring-[#1D82B8]/10 transition">
                        </div>
                        @error('phone') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Password -->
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
                        <input type="password" name="password" id="regPassword" placeholder="Minimal 8 karakter"
                            required
                            class="w-full pl-11 pr-11 py-3 text-sm bg-slate-50/70 border border-slate-200 rounded-xl placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-[#1D82B8] focus:ring-4 focus:ring-[#1D82B8]/10 transition">
                        <button type="button" onclick="togglePass('regPassword')"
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
                    @error('password') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Konfirmasi Password -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Konfirmasi Kata Sandi</label>
                    <div class="relative group">
                        <span
                            class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400 group-focus-within:text-[#1D82B8] transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </span>
                        <input type="password" name="password_confirmation" id="regConfirmPassword"
                            placeholder="Ulangi kata sandi" required
                            class="w-full pl-11 pr-11 py-3 text-sm bg-slate-50/70 border border-slate-200 rounded-xl placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-[#1D82B8] focus:ring-4 focus:ring-[#1D82B8]/10 transition">
                        <button type="button" onclick="togglePass('regConfirmPassword')"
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

                <button type="submit"
                    class="w-full bg-[#167DB5] hover:bg-[#126897] active:scale-[0.99] text-white font-semibold text-sm py-3.5 px-5 rounded-xl flex items-center justify-center relative shadow-lg shadow-[#167DB5]/25 transition cursor-pointer mt-2 group">
                    <span>Daftar Sekarang</span>
                    <svg class="w-5 h-5 absolute right-5 transition-transform group-hover:translate-x-1" fill="none"
                        stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </button>
            </form>

            <p class="mt-6 pt-5 border-t border-slate-100 text-center text-sm text-slate-600">
                Sudah punya akun? <a href="{{ url('/login') }}"
                    class="font-bold text-[#1D82B8] hover:text-[#126897] hover:underline transition">Masuk di sini</a>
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