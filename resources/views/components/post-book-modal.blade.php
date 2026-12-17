<div id="postModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 sm:p-6">

    <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm transition-opacity" onclick="closePostModal()"></div>

    <div class="relative bg-white w-full max-w-[900px] max-h-[90vh] rounded-3xl shadow-2xl overflow-hidden flex flex-col transform scale-95 opacity-0 transition-all duration-300"
        id="postModalContent">

        <div class="px-6 py-5 border-b border-slate-100 flex justify-between items-start shrink-0">
            <div>
                <span
                    class="inline-flex items-center gap-1.5 bg-blue-50 text-[#1D82B8] text-[10px] font-bold px-2.5 py-1 rounded-md mb-2">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                    </svg>
                    Donasi Buku
                </span>
                <h2 class="text-2xl font-extrabold text-slate-900">Posting Buku Baru</h2>
                <p class="text-sm text-slate-500 mt-1">Masukkan detail buku pelajaran atau kuliah yang ingin
                    didonasikan.</p>
            </div>
            <button onclick="closePostModal()"
                class="p-2 text-slate-400 hover:text-slate-700 hover:bg-slate-100 rounded-full transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="p-6 lg:p-8 overflow-y-auto custom-scrollbar flex-grow">

            @if(session('error_book'))
                <div
                    class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm flex items-start gap-2">
                    <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('error_book') }}</span>
                </div>
            @endif

            <form id="postBookForm" action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data"
                class="flex flex-col md:flex-row gap-8">
                @csrf

                <div class="w-full md:w-1/3 shrink-0">
                    <div
                        class="w-full aspect-[3/4] border-2 border-dashed border-slate-300 rounded-2xl bg-slate-50 flex flex-col items-center justify-center cursor-pointer hover:bg-slate-100 hover:border-[#1D82B8] transition relative overflow-hidden group">
                        <input type="file" name="cover_image" accept="image/*"
                            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                            onchange="previewModalImage(event)">

                        <div id="modal-upload-placeholder" class="text-center p-4">
                            <div
                                class="w-14 h-14 rounded-2xl bg-white shadow-sm flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition">
                                <svg class="w-7 h-7 text-[#1D82B8]" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                </svg>
                            </div>
                            <p class="text-sm font-bold text-slate-800 mb-1">Foto Cover Buku</p>
                            <p class="text-[11px] text-slate-500 leading-relaxed px-4">Unggah foto cover tampak
                                depan.<br>PNG, JPG, WEBP • Maks. 5MB</p>
                        </div>

                        <img id="modal-image-preview" src="" alt="Preview"
                            class="hidden w-full h-full object-cover absolute inset-0">
                    </div>
                    @error('cover_image') <span
                    class="text-red-500 text-xs mt-2 block text-center">{{ $message }}</span> @enderror
                </div>

                <div class="w-full md:w-2/3 space-y-4">

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Judul Buku <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="title" value="{{ old('title') }}" required
                            placeholder="Contoh: Kalkulus Edisi 9 – Dale Varberg"
                            class="w-full px-4 py-2.5 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:border-[#1D82B8] focus:ring-2 focus:ring-[#1D82B8]/15 transition">
                        @error('title') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Jenjang Pendidikan <span
                                    class="text-red-500">*</span></label>
                            <div class="relative">
                                <select name="level" required
                                    class="w-full appearance-none px-4 py-2.5 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:border-[#1D82B8] cursor-pointer transition">
                                    <option value="">Pilih Jenjang</option>
                                    <option value="SD" {{ old('level') == 'SD' ? 'selected' : '' }}>SD</option>
                                    <option value="SMP" {{ old('level') == 'SMP' ? 'selected' : '' }}>SMP</option>
                                    <option value="SMA" {{ old('level') == 'SMA' ? 'selected' : '' }}>SMA / SMK</option>
                                    <option value="Kuliah" {{ old('level') == 'Kuliah' ? 'selected' : '' }}>Kuliah
                                    </option>
                                </select>
                                <svg class="w-4 h-4 text-slate-400 absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none"
                                    fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                            @error('level') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Kategori / Mapel <span
                                    class="text-red-500">*</span></label>
                            <div class="relative">
                                <select name="category" required
                                    class="w-full appearance-none px-4 py-2.5 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:border-[#1D82B8] cursor-pointer transition">
                                    <option value="">Pilih Kategori</option>
                                    <option value="Matematika" {{ old('category') == 'Matematika' ? 'selected' : '' }}>
                                        Matematika</option>
                                    <option value="Fisika" {{ old('category') == 'Fisika' ? 'selected' : '' }}>Fisika
                                    </option>
                                    <option value="Biologi" {{ old('category') == 'Biologi' ? 'selected' : '' }}>Biologi
                                    </option>
                                    <option value="Teknik" {{ old('category') == 'Teknik' ? 'selected' : '' }}>Teknik
                                    </option>
                                </select>
                                <svg class="w-4 h-4 text-slate-400 absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none"
                                    fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                            @error('category') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Kondisi Buku <span
                                    class="text-red-500">*</span></label>
                            <div class="relative">
                                <select name="condition" required
                                    class="w-full appearance-none px-4 py-2.5 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:border-[#1D82B8] cursor-pointer transition">
                                    <option value="">Pilih Kondisi</option>
                                    <option value="Sangat Baik" {{ old('condition') == 'Sangat Baik' ? 'selected' : '' }}>
                                        Sangat Baik (98-100%)</option>
                                    <option value="Baik" {{ old('condition') == 'Baik' ? 'selected' : '' }}>Baik (80-97%)
                                    </option>
                                    <option value="Layak" {{ old('condition') == 'Layak' ? 'selected' : '' }}>Layak
                                        (60-79%)</option>
                                </select>
                                <svg class="w-4 h-4 text-slate-400 absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none"
                                    fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                            @error('condition') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Tahun Terbit /
                                Edisi</label>
                            <input type="text" name="year" value="{{ old('year') }}"
                                placeholder="Contoh: 2018 / Edisi 9"
                                class="w-full px-4 py-2.5 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:border-[#1D82B8] focus:ring-2 focus:ring-[#1D82B8]/15 transition">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Catatan & Deskripsi
                            Buku</label>
                        <textarea name="description" rows="4"
                            placeholder="Jelaskan kondisi fisik buku atau catatan singkat untuk penerima..."
                            class="w-full px-4 py-2.5 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:border-[#1D82B8] focus:ring-2 focus:ring-[#1D82B8]/15 transition resize-none leading-relaxed">{{ old('description') }}</textarea>
                    </div>
                </div>
            </form>
        </div>

        <div
            class="px-6 py-4 border-t border-slate-100 bg-slate-50 flex flex-col sm:flex-row justify-between items-center gap-4 shrink-0">
            <label class="inline-flex items-center gap-2 cursor-pointer text-sm text-slate-600">
                <input type="checkbox" checked
                    class="w-4 h-4 rounded border-slate-300 text-[#1D82B8] focus:ring-[#1D82B8]">
                <span>Buku ini didonasikan <strong class="text-slate-900">gratis & sukarela</strong>.</span>
            </label>
            <div class="flex gap-3 w-full sm:w-auto">
                <button type="button" onclick="closePostModal()"
                    class="w-full sm:w-auto px-6 py-2.5 bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 text-sm font-semibold rounded-xl transition shadow-sm">
                    Batal
                </button>
                <button type="submit" form="postBookForm"
                    class="w-full sm:w-auto px-8 py-2.5 bg-[#1D82B8] hover:bg-[#156591] text-white text-sm font-semibold rounded-xl shadow-md transition flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    Posting Buku
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function openPostModal() {
        const modal = document.getElementById('postModal');
        const content = document.getElementById('postModalContent');

        modal.classList.remove('hidden');
        modal.classList.add('flex');

        setTimeout(() => {
            content.classList.remove('scale-95', 'opacity-0');
            content.classList.add('scale-100', 'opacity-100');
        }, 10);
    }

    function closePostModal() {
        const modal = document.getElementById('postModal');
        const content = document.getElementById('postModalContent');

        content.classList.remove('scale-100', 'opacity-100');
        content.classList.add('scale-95', 'opacity-0');

        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }, 300);
    }

    function previewModalImage(event) {
        const reader = new FileReader();
        reader.onload = function () {
            const output = document.getElementById('modal-image-preview');
            output.src = reader.result;
            output.classList.remove('hidden');
            document.getElementById('modal-upload-placeholder').classList.add('hidden');
        };

        if (event.target.files && event.target.files[0]) {
            reader.readAsDataURL(event.target.files[0]);
        }
    }
</script>