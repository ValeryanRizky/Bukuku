@extends('layouts.app')

@section('content')
    <div class="w-full max-w-[1300px] mx-auto px-4 sm:px-6 lg:px-8 py-10">

        <!-- Header Halaman -->
        <div class="mb-8">
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Profil Pengguna</h1>
            <p class="text-slate-500 text-sm mt-1">Kelola informasi pribadi, institusi, dan akun DonasiBuku.id milikmu.</p>
        </div>

        <!-- Alert Notifikasi Sukses (Desain Baru) -->
        @if(session('success'))
            <div id="success-alert" class="mb-6 transform transition-all duration-500 ease-in-out">
                <div class="bg-green-50 border border-green-200 rounded-2xl p-4 flex items-start gap-4 shadow-sm">
                    <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <div class="flex-grow pt-1">
                        <h4 class="text-sm font-bold text-green-800">Berhasil!</h4>
                        <p class="text-sm text-green-700 mt-0.5">{{ session('success') }}</p>
                    </div>
                    <button onclick="closeAlert()" class="p-1.5 text-green-500 hover:bg-green-100 rounded-lg transition shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>
        @endif

        <!-- Layout Grid (Kiri: Profil Card, Kanan: Form) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <!-- KOLOM KIRI: Kartu Profil -->
            <div class="lg:col-span-4 bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
                <!-- Cover & Avatar -->
                <div class="h-28 bg-gradient-to-r from-[#FDFBF7] to-[#EAF4F9] relative">
                    <div class="absolute -bottom-12 left-1/2 -translate-x-1/2">
                        <div class="relative">
                            <div class="w-24 h-24 rounded-full object-cover border-4 border-white shadow-md bg-[#1D82B8] text-white flex items-center justify-center font-bold text-3xl">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </div>
                            <div class="absolute bottom-1 right-1 bg-white rounded-full p-1 shadow-sm">
                                <div class="w-3 h-3 bg-green-500 rounded-full border border-white"></div>
                            </div>
                        </div>
                    </div>
                    <!-- Badge Terverifikasi -->
                    <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm border border-slate-200 text-green-600 text-[10px] font-bold px-2.5 py-1 rounded-full shadow-sm flex items-center gap-1">
                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        Pelajar Terverifikasi
                    </div>
                </div>

                <!-- Info Teks -->
                <div class="pt-16 pb-6 px-6 text-center border-b border-slate-100">
                    <h2 class="text-xl font-extrabold text-slate-900">{{ $user->name }}</h2>
                    <p class="text-sm text-slate-500 mt-1">
                        {{ $user->username ? '@' . $user->username : '@' . $user->email }}
                    </p>
                    <p class="text-sm text-slate-600 mt-4 leading-relaxed px-2">
                        {{ $user->bio ?? 'Belum ada bio.' }}
                    </p>
                </div>

                <!-- Info Detail -->
                <div class="p-6 space-y-3.5">
                    <div class="flex items-center gap-3 text-sm text-slate-600">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        {{ $user->city ?? 'Lokasi belum diatur' }}
                    </div>
                    <div class="flex items-center gap-3 text-sm text-slate-600">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        Bergabung Sejak {{ $user->created_at->translatedFormat('d F Y') }}
                    </div>
                    <div class="flex items-center gap-3 text-sm text-slate-600">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                        {{ $user->phone ?? 'Nomor belum diatur' }}
                    </div>
                </div>

                <!-- Statistik -->
                <div class="px-6 py-5 border-t border-slate-100 bg-slate-50/50 flex justify-between items-center">
                    <div class="text-center w-1/2 border-r border-slate-200">
                        <div class="text-xl font-extrabold text-slate-900">12</div>
                        <div class="text-[11px] text-slate-500 font-medium mt-0.5">Donasi Berhasil</div>
                    </div>
                    <div class="text-center w-1/2">
                        <div class="text-xl font-extrabold text-slate-900">150+</div>
                        <div class="text-[11px] text-slate-500 font-medium mt-0.5">Buku Tersalurkan</div>
                    </div>
                </div>
            </div>

            <!-- KOLOM KANAN: Form Data -->
            <div class="lg:col-span-8 bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
                <!-- Tabs -->
                <div class="flex border-b border-slate-200 bg-slate-50/50">
                    <button class="flex items-center gap-2 px-8 py-4 text-sm font-bold text-[#1D82B8] border-b-2 border-[#1D82B8] bg-white">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        Biodata & Akun
                    </button>
                </div>

                <!-- Form Area -->
                <div class="p-8">
                    <div class="mb-6">
                        <h3 class="text-lg font-bold text-slate-900">Informasi Pribadi & Akun</h3>
                        <p class="text-sm text-slate-500 mt-1">Pastikan data diri dan kontakmu valid agar mempermudah serah terima buku.</p>
                    </div>

                    <!-- MENGHUBUNGKAN FORM KE ROUTE UPDATE -->
                    <form action="{{ route('profile.update') }}" method="POST" class="space-y-5">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <!-- Nama Lengkap -->
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Lengkap</label>
                                <div class="relative group">
                                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 group-focus-within:text-[#1D82B8] transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                    </span>
                                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                                        class="w-full pl-10 pr-4 py-2.5 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:border-[#1D82B8] focus:ring-2 focus:ring-[#1D82B8]/15 transition">
                                </div>
                                @error('name') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <!-- Email -->
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Email</label>
                                <div class="relative group">
                                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 group-focus-within:text-[#1D82B8] transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                    </span>
                                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                                        class="w-full pl-10 pr-4 py-2.5 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:border-[#1D82B8] focus:ring-2 focus:ring-[#1D82B8]/15 transition">
                                </div>
                                @error('email') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <!-- No Telp -->
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nomor Telepon/WhatsApp</label>
                                <div class="relative group flex items-center">
                                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                        </svg>
                                    </span>
                                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" required
                                        class="w-full pl-10 pr-28 py-2.5 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:border-[#1D82B8] focus:ring-2 focus:ring-[#1D82B8]/15 transition">
                                    <span class="absolute right-2 top-1/2 -translate-y-1/2 bg-green-50 text-green-600 border border-green-200 text-[10px] font-bold px-2 py-1 rounded flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                        Terverifikasi
                                    </span>
                                </div>
                                @error('phone') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                            </div>

                            <!-- Institusi -->
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Institusi / Sekolah</label>
                                <div class="relative group">
                                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 group-focus-within:text-[#1D82B8] transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                        </svg>
                                    </span>
                                    <input type="text" name="institution" value="{{ old('institution', $user->institution) }}" placeholder="Contoh: Universitas Indonesia"
                                        class="w-full pl-10 pr-4 py-2.5 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:border-[#1D82B8] focus:ring-2 focus:ring-[#1D82B8]/15 transition">
                                </div>
                            </div>

                            <!-- Kota -->
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Kota / Kabupaten</label>
                                <div class="relative group">
                                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 group-focus-within:text-[#1D82B8] transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </span>
                                    <input type="text" name="city" value="{{ old('city', $user->city) }}" placeholder="Contoh: Tangerang, Banten"
                                        class="w-full pl-10 pr-4 py-2.5 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:border-[#1D82B8] focus:ring-2 focus:ring-[#1D82B8]/15 transition">
                                </div>
                            </div>

                            <!-- Alamat -->
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Alamat Rumah</label>
                                <div class="relative group">
                                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 group-focus-within:text-[#1D82B8] transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                        </svg>
                                    </span>
                                    <input type="text" name="address" value="{{ old('address', $user->address) }}" placeholder="Detail alamat"
                                        class="w-full pl-10 pr-4 py-2.5 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:border-[#1D82B8] focus:ring-2 focus:ring-[#1D82B8]/15 transition">
                                </div>
                            </div>
                        </div>

                        <!-- Tentang Saya -->
                        <div class="pt-2">
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Tentang Saya (Bio)</label>
                            <div class="relative group">
                                <textarea name="bio" rows="3" placeholder="Ceritakan sedikit tentang dirimu..."
                                    class="w-full p-4 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:border-[#1D82B8] focus:ring-2 focus:ring-[#1D82B8]/15 transition resize-none leading-relaxed">{{ old('bio', $user->bio) }}</textarea>
                            </div>
                        </div>

                        <!-- Footer Form (Tombol) -->
                        <div class="pt-6 mt-6 border-t border-slate-100 flex flex-col sm:flex-row justify-between items-center gap-4">
                            <p class="text-xs text-slate-400">Terakhir diperbarui: {{ $user->updated_at->format('d M Y') }}</p>
                            <div class="flex gap-3 w-full sm:w-auto">
                                <button type="submit" class="w-full sm:w-auto px-6 py-2.5 bg-[#1D82B8] hover:bg-[#156591] text-white text-sm font-semibold rounded-xl shadow-sm transition">
                                    Simpan Perubahan
                                </button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>

        </div>

        <!-- Footer Copyright -->
        <div class="mt-16 text-center text-xs text-slate-400">
            © 2026 DonasiBuku.id • Platform Donasi Buku Terbesar di Indonesia • Semua Hak Dilindungi.
        </div>

    </div>

    <!-- SCRIPT UNTUK ALERT AUTO-HIDE -->
    <script>
        function closeAlert() {
            const alert = document.getElementById('success-alert');
            if(alert) {
                alert.classList.add('opacity-0', '-translate-y-4');
                setTimeout(() => alert.remove(), 500);
            }
        }

        // Otomatis hilang setelah 4 detik
        document.addEventListener('DOMContentLoaded', () => {
            const alert = document.getElementById('success-alert');
            if(alert) {
                setTimeout(() => {
                    closeAlert();
                }, 4000);
            }
        });
    </script>
@endsection