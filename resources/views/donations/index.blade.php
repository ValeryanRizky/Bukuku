@extends('layouts.app')

@section('content')
    <div class="w-full max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10 py-8 lg:py-12">

        <div
            class="bg-gradient-to-br from-[#FDFBF7] to-[#F4F9FC] rounded-[2rem] p-8 lg:p-10 mb-8 border border-slate-200/60 shadow-sm">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-8">
                <div>
                    <p class="text-sm font-semibold text-slate-500 mb-1 tracking-wide">Donatur Buku Pelajaran & Kuliah</p>
                    <h1 class="text-3xl lg:text-[2.5rem] font-extrabold text-slate-900 leading-tight tracking-tight">Donasi
                        Buku Saya</h1>
                    <p class="text-slate-600 text-sm lg:text-base mt-2 max-w-2xl">Kelola koleksi buku pelajaran dan kuliah
                        yang kamu bagikan ke sesama pelajar.</p>
                </div>
                <button type="button" onclick="openPostModal()"
                    class="bg-[#1D82B8] hover:bg-[#156591] text-white font-semibold text-sm px-6 py-3.5 rounded-xl transition shadow-md flex items-center gap-2 whitespace-nowrap">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    Posting Buku Baru
                </button>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 gap-4 lg:gap-8 pt-6 border-t border-slate-200/80">
                <div class="flex items-center gap-4">
                    <div
                        class="w-14 h-14 rounded-2xl bg-white flex items-center justify-center text-[#1D82B8] shadow-sm border border-slate-100">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <div>
                        <div class="text-2xl lg:text-3xl font-extrabold text-slate-900">{{ $allMyBooks->count() }}</div>
                        <div class="text-xs lg:text-sm text-slate-500 font-medium mt-1">Total Buku Diposting</div>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <div
                        class="w-14 h-14 rounded-2xl bg-white flex items-center justify-center text-green-600 shadow-sm border border-slate-100">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                        </svg>
                    </div>
                    <div>
                        <div class="text-2xl lg:text-3xl font-extrabold text-slate-900">
                            {{ $allMyBooks->where('status', 'Tersedia')->count() }}
                        </div>
                        <div class="text-xs lg:text-sm text-slate-500 font-medium mt-1">Status Tersedia</div>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <div
                        class="w-14 h-14 rounded-2xl bg-white flex items-center justify-center text-slate-500 shadow-sm border border-slate-100">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <div>
                        <div class="text-2xl lg:text-3xl font-extrabold text-slate-900">01</div>
                        <div class="text-xs lg:text-sm text-slate-500 font-medium mt-1">Sudah Tersalurkan</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
            <div class="flex items-center bg-slate-100/80 p-1.5 rounded-xl border border-slate-200/60">
                <a href="{{ route('donations.index') }}"
                    class="{{ !request('status') ? 'bg-white text-slate-800 shadow-sm' : 'text-slate-500 hover:text-slate-800 hover:bg-slate-200/50' }} px-6 py-2.5 rounded-lg text-sm font-bold transition">
                    Semua ({{ $allMyBooks->count() }})
                </a>
                <a href="{{ route('donations.index', ['status' => 'Tersedia']) }}"
                    class="{{ request('status') == 'Tersedia' ? 'bg-white text-slate-800 shadow-sm' : 'text-slate-500 hover:text-slate-800 hover:bg-slate-200/50' }} px-6 py-2.5 rounded-lg text-sm font-semibold transition">
                    Tersedia ({{ $allMyBooks->where('status', 'Tersedia')->count() }})
                </a>
                <a href="{{ route('donations.index', ['status' => 'Sudah Diambil']) }}"
                    class="{{ request('status') == 'Sudah Diambil' ? 'bg-white text-slate-800 shadow-sm' : 'text-slate-500 hover:text-slate-800 hover:bg-slate-200/50' }} px-6 py-2.5 rounded-lg text-sm font-semibold transition">
                    Sudah Diambil ({{ $allMyBooks->where('status', 'Sudah Diambil')->count() }})
                </a>
            </div>

            <div class="relative">
                <select
                    class="appearance-none bg-white border border-slate-200 text-slate-700 py-2.5 pl-5 pr-10 rounded-xl text-sm font-semibold focus:outline-none focus:border-[#1D82B8] cursor-pointer shadow-sm">
                    <option>Urutkan: Terbaru</option>
                </select>
                <svg class="w-4 h-4 text-slate-400 absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none"
                    fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                </svg>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 lg:gap-8">
            @forelse($myBooks as $book)
                <div
                    class="bg-white rounded-3xl border border-slate-200 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col overflow-hidden group">
                    <div class="p-6 flex gap-5">
                        <div class="relative w-24 h-36 shrink-0 overflow-hidden rounded-xl bg-slate-100">
                            @if($book->cover_image)
                                <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            @else
                                <div class="w-full h-full bg-slate-200 flex items-center justify-center text-slate-400">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            @endif
                        </div>
                        <div class="flex-grow flex flex-col pt-1">
                            <h3
                                class="text-[17px] font-bold text-slate-900 leading-snug mb-2 group-hover:text-[#1D82B8] transition">
                                {{ $book->title }}
                            </h3>
                            <div class="flex flex-wrap gap-2 mb-3">
                                <span
                                    class="bg-slate-100 text-slate-600 text-[10px] font-bold px-2 py-1 rounded-md uppercase tracking-wider">{{ $book->level }}</span>
                                @if($book->status == 'Tersedia')
                                    <span
                                        class="bg-green-50 text-green-700 border border-green-200 text-[10px] font-bold px-2 py-1 rounded-md uppercase tracking-wider flex items-center gap-1">
                                        <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Tersedia
                                    </span>
                                @else
                                    <span
                                        class="bg-slate-100 text-slate-500 border border-slate-200 text-[10px] font-bold px-2 py-1 rounded-md uppercase tracking-wider flex items-center gap-1">
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> Diambil
                                    </span>
                                @endif
                            </div>
                            <p class="text-xs text-slate-500 mt-auto">{{ $book->category }} • Kondisi {{ $book->condition }}</p>
                        </div>
                    </div>

                    @if($book->status == 'Sudah Diambil')
                        <div class="px-6 pb-5">
                            <div class="bg-green-50 border border-green-200/60 rounded-xl p-3 flex items-start gap-2.5">
                                <div class="bg-green-100 rounded-full p-1 shrink-0 mt-0.5">
                                    <svg class="w-3.5 h-3.5 text-green-600" fill="none" stroke="currentColor" stroke-width="2.5"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                <p class="text-xs text-green-900 font-medium leading-relaxed">Buku sudah berhasil diambil.</p>
                            </div>
                        </div>
                    @endif

                    <div class="p-4 bg-slate-50 border-t border-slate-100 flex gap-2 mt-auto">
                        @if($book->status == 'Tersedia')
                            <button type="button"
                                class="flex-1 bg-white border border-slate-200 text-slate-700 hover:bg-slate-100 text-sm font-semibold py-2.5 rounded-xl transition shadow-sm">
                                Tandai Diambil
                            </button>
                        @else
                            <button type="button"
                                class="flex-1 bg-white border border-slate-200 text-slate-700 hover:bg-slate-100 text-sm font-semibold py-2.5 rounded-xl transition shadow-sm">
                                Detail Serah Terima
                            </button>
                        @endif

                        <form action="{{ route('books.destroy', $book->id) }}" method="POST" class="inline-block"
                            onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="w-[42px] h-[42px] shrink-0 bg-white border border-red-200 text-red-500 hover:bg-red-50 hover:border-red-300 rounded-xl transition shadow-sm flex items-center justify-center"
                                title="Hapus Buku">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white rounded-3xl border border-slate-200 p-10 text-center text-slate-500">
                    Kamu belum memposting buku apa pun. Yuk mulai berdonasi!
                </div>
            @endforelse
        </div>
    </div>
@endsection