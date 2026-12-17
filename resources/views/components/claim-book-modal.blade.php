<div id="claimModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 sm:p-6">
    <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity" onclick="closeClaimModal()"></div>

    <div class="relative bg-white w-full max-w-[750px] rounded-3xl shadow-2xl overflow-hidden flex flex-col transform scale-95 opacity-0 transition-all duration-300"
        id="claimModalContent">

        <!-- Header -->
        <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-start shrink-0">
            <div>
                <span
                    class="inline-flex items-center gap-1.5 bg-blue-50 text-[#1D82B8] text-[10px] font-bold px-2.5 py-1 rounded-md mb-2">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    Ajukan Klaim
                </span>
                <h2 class="text-2xl font-extrabold text-slate-900">Ajukan Klaim Buku</h2>
                <p class="text-sm text-slate-500 mt-1">Kirim pengajuan klaim kepada pemilik buku untuk serah terima.</p>
            </div>
            <button onclick="closeClaimModal()"
                class="p-2 text-slate-400 hover:text-slate-700 hover:bg-slate-100 rounded-full transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Body -->
        <div class="p-6 lg:p-8 overflow-y-auto flex-grow">
            <form id="claimForm" action="{{ route('claims.store') }}" method="POST"
                class="flex flex-col md:flex-row gap-6">
                @csrf
                <input type="hidden" name="book_id" id="claim-book-id" value="">

                <!-- Sisi Kiri: Info Buku -->
                <div class="w-full md:w-[220px] shrink-0">
                    <div
                        class="p-4 bg-slate-50 border border-slate-200 rounded-2xl flex flex-col items-center text-center">
                        <img id="claim-book-image" src="" alt="Cover"
                            class="w-20 h-28 object-cover rounded-lg shadow-md mb-3 hidden">
                        <div id="claim-image-placeholder"
                            class="w-20 h-28 bg-slate-200 rounded-lg flex items-center justify-center text-slate-400 mb-3">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <h3 class="text-sm font-bold text-slate-900 leading-snug mb-1" id="claim-book-title">Judul Buku
                        </h3>
                        <p class="text-[11px] text-slate-500" id="claim-book-meta">Level • Kategori</p>
                        <span
                            class="mt-3 bg-green-50 text-green-700 border border-green-200 text-[10px] font-bold px-2.5 py-1 rounded-md">Tersedia</span>
                    </div>
                </div>

                <!-- Sisi Kanan: Form -->
                <div class="w-full md:w-full space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Keperluan / Alasan Klaim <span
                                class="text-red-500">*</span></label>
                        <textarea name="reason" rows="3" required
                            placeholder="Contoh: Saya mahasiswa semester 1 jurusan Teknik yang membutuhkan buku ini untuk mata kuliah Kalkulus Dasar..."
                            class="w-full px-4 py-3 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:border-[#1D82B8] focus:ring-2 focus:ring-[#1D82B8]/15 transition resize-none leading-relaxed"></textarea>
                        @error('reason') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Alamat Pengiriman / Pengambilan
                            <span class="text-red-500">*</span></label>
                        <div class="relative group">
                            <span
                                class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 group-focus-within:text-[#1D82B8] transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </span>
                            <input type="text" name="shipping_address" required value="{{ Auth::user()->address }}"
                                placeholder="Contoh: Jl. Merdeka No. 12, Cipondoh, Tangerang"
                                class="w-full pl-10 pr-4 py-3 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:border-[#1D82B8] focus:ring-2 focus:ring-[#1D82B8]/15 transition">
                        </div>
                        @error('shipping_address') <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Hanya No WhatsApp (Full Width) -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">No. WhatsApp</label>
                        <div class="relative group">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                            </span>
                            <input type="text" value="{{ Auth::user()->phone ?? 'Belum diatur' }}" readonly
                                class="w-full pl-10 pr-4 py-3 text-sm bg-slate-50 border border-slate-200 rounded-xl text-slate-500 cursor-not-allowed">
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Footer (Tombol) -->
        <div
            class="px-6 py-4 border-t border-slate-100 bg-slate-50 flex flex-col sm:flex-row justify-between items-center gap-4 shrink-0">
            <label
                class="inline-flex items-start sm:items-center gap-2 cursor-pointer text-sm text-slate-600 leading-tight">
                <input type="checkbox" required
                    class="mt-0.5 sm:mt-0 w-4 h-4 rounded border-slate-300 text-[#1D82B8] focus:ring-[#1D82B8]">
                <span>Saya setuju untuk merawat buku ini & menggunakannya secara bijak.</span>
            </label>
            <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
                <button type="button" onclick="closeClaimModal()"
                    class="w-full sm:w-auto px-6 py-2.5 bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 text-sm font-semibold rounded-xl transition shadow-sm whitespace-nowrap">
                    Batal
                </button>
                <button type="submit" form="claimForm"
                    class="w-full sm:w-auto px-6 py-2.5 bg-[#1D82B8] hover:bg-[#156591] text-white text-sm font-semibold rounded-xl shadow-md transition flex items-center justify-center gap-2 whitespace-nowrap">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                    </svg>
                    Kirim Klaim
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function openClaimModal(id, title, level, category, coverImage) {
        document.getElementById('claim-book-id').value = id;
        document.getElementById('claim-book-title').innerText = title;
        document.getElementById('claim-book-meta').innerText = level + ' • ' + category;

        if (coverImage) {
            document.getElementById('claim-book-image').src = '/storage/' + coverImage;
            document.getElementById('claim-book-image').classList.remove('hidden');
            document.getElementById('claim-image-placeholder').classList.add('hidden');
        } else {
            document.getElementById('claim-book-image').classList.add('hidden');
            document.getElementById('claim-image-placeholder').classList.remove('hidden');
        }

        const modal = document.getElementById('claimModal');
        const content = document.getElementById('claimModalContent');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        setTimeout(() => {
            content.classList.remove('scale-95', 'opacity-0');
            content.classList.add('scale-100', 'opacity-100');
        }, 10);
    }

    function closeClaimModal() {
        const modal = document.getElementById('claimModal');
        const content = document.getElementById('claimModalContent');
        content.classList.remove('scale-100', 'opacity-100');
        content.classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }, 300);
    }
</script>