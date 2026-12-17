@extends('layouts.app')

@section('content')
    @push('head')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    @endpush

    <div class="w-full px-4 sm:px-6 lg:px-10 py-8">

        <div class="bg-gradient-to-r from-[#156591] via-[#1D82B8] to-[#38A3D1] rounded-3xl p-7 sm:p-9 lg:px-11 lg:py-10 mb-8 shadow-sm">
            <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-8">

                <div class="max-w-xl">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 backdrop-blur-sm border border-white/25 text-xs font-semibold text-white mb-3">
                        <span class="w-2 h-2 rounded-full bg-white"></span>
                        <span>Platform Berbagi Buku Pelajaran & Kuliah</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl lg:text-[2.25rem] font-extrabold text-white leading-[1.2] tracking-tight">
                        Halo, {{ explode(' ', trim(Auth::user()->name))[0] }}!<br>
                        Mari Berbagi Jendela Dunia
                    </h1>
                    <p class="mt-3 text-sky-50/90 text-sm sm:text-base leading-relaxed">
                        Posting buku pelajaran atau kuliah yang sudah tidak terpakai, atau ajukan klaim buku yang sedang kamu butuhkan.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 xl:min-w-[480px]">
                    <div class="bg-white/95 backdrop-blur-md border border-white/60 rounded-2xl p-4 flex items-center gap-3.5 shadow-sm">
                        <div class="w-11 h-11 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600 shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                        <div>
                            <div class="font-extrabold text-slate-900 text-xl leading-none">{{ $totalBooks ?? 0 }}</div>
                            <div class="text-xs text-slate-500 font-medium mt-1">Buku Tersedia</div>
                        </div>
                    </div>

                    <div class="bg-white/95 backdrop-blur-md border border-white/60 rounded-2xl p-4 flex items-center gap-3.5 shadow-sm">
                        <div class="w-11 h-11 rounded-xl bg-amber-50 flex items-center justify-center text-amber-600 shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                            </svg>
                        </div>
                        <div>
                            <div class="font-extrabold text-slate-900 text-xl leading-none">{{ $myDonationsCount ?? 0 }}</div>
                            <div class="text-xs text-slate-500 font-medium mt-1">Donasi Saya</div>
                        </div>
                    </div>

                    <div class="bg-white/95 backdrop-blur-md border border-white/60 rounded-2xl p-4 flex items-center gap-3.5 shadow-sm">
                        <div class="w-11 h-11 rounded-xl bg-sky-50 flex items-center justify-center text-[#1D82B8] shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <div>
                            <div class="font-extrabold text-slate-900 text-xl leading-none">480+</div>
                            <div class="text-xs text-slate-500 font-medium mt-1">Taman Baca</div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <div class="flex flex-col lg:flex-row gap-8">

            <div class="lg:w-3/4 xl:w-4/5">

                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 mb-6 shadow-2xs">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
                        <div>
                            <h2 class="text-base font-bold text-slate-900">Pilih Jenjang Pendidikan</h2>
                            @if(request('search'))
                                <p class="text-xs text-slate-500 mt-1">Menampilkan hasil untuk: <strong class="text-[#1D82B8]">"{{ request('search') }}"</strong></p>
                            @endif
                        </div>
                        <span class="text-xs text-slate-500 font-medium">Menampilkan <strong class="text-slate-800">{{ $totalBooks ?? 0 }}</strong> Buku Tersedia</span>
                    </div>

                    <form action="{{ route('dashboard') }}" method="GET" class="flex flex-wrap items-center justify-between gap-3">
                        <input type="hidden" name="search" value="{{ request('search') }}">
                        
                        <div class="flex flex-wrap gap-2">
                            <button type="submit" name="level" value="" 
                                class="px-4 py-2 rounded-xl text-xs font-semibold flex items-center gap-2 cursor-pointer shadow-2xs {{ !request('level') ? 'bg-[#1D82B8] text-white border-transparent' : 'bg-slate-50 border border-slate-200/80 text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition-colors' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                                </svg>
                                Semua Jenjang
                            </button>
                            <button type="submit" name="level" value="SD" 
                                class="px-4 py-2 rounded-xl text-xs font-semibold flex items-center gap-2 cursor-pointer shadow-2xs {{ request('level') == 'SD' ? 'bg-[#1D82B8] text-white border-transparent' : 'bg-slate-50 border border-slate-200/80 text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition-colors' }}">
                                <span class="w-2 h-2 rounded-full bg-rose-400"></span> SD
                            </button>
                            <button type="submit" name="level" value="SMP" 
                                class="px-4 py-2 rounded-xl text-xs font-semibold flex items-center gap-2 cursor-pointer shadow-2xs {{ request('level') == 'SMP' ? 'bg-[#1D82B8] text-white border-transparent' : 'bg-slate-50 border border-slate-200/80 text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition-colors' }}">
                                <span class="w-2 h-2 rounded-full bg-sky-400"></span> SMP
                            </button>
                            <button type="submit" name="level" value="SMA" 
                                class="px-4 py-2 rounded-xl text-xs font-semibold flex items-center gap-2 cursor-pointer shadow-2xs {{ request('level') == 'SMA' ? 'bg-[#1D82B8] text-white border-transparent' : 'bg-slate-50 border border-slate-200/80 text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition-colors' }}">
                                <span class="w-2 h-2 rounded-full bg-amber-400"></span> SMA / SMK
                            </button>
                            <button type="submit" name="level" value="Kuliah" 
                                class="px-4 py-2 rounded-xl text-xs font-semibold flex items-center gap-2 cursor-pointer shadow-2xs {{ request('level') == 'Kuliah' ? 'bg-[#1D82B8] text-white border-transparent' : 'bg-slate-50 border border-slate-200/80 text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition-colors' }}">
                                <span class="w-2 h-2 rounded-full bg-indigo-500"></span> Kuliah
                            </button>
                        </div>

                        <div class="flex flex-wrap items-center gap-2.5 w-full sm:w-auto">
                            <select name="category" onchange="this.form.submit()" 
                                class="flex-1 sm:flex-initial py-2 pl-3.5 pr-8 text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl text-slate-700 focus:outline-none focus:bg-white focus:border-[#1D82B8] transition cursor-pointer">
                                <option value="">Semua Mata Kuliah / Pelajaran</option>
                                <option value="Matematika" {{ request('category') == 'Matematika' ? 'selected' : '' }}>Matematika & Kalkulus</option>
                                <option value="Fisika" {{ request('category') == 'Fisika' ? 'selected' : '' }}>Fisika</option>
                                <option value="Biologi" {{ request('category') == 'Biologi' ? 'selected' : '' }}>Biologi</option>
                                <option value="Teknik" {{ request('category') == 'Teknik' ? 'selected' : '' }}>Informatika & Pemrograman</option>
                            </select>

                            <select name="sort" onchange="this.form.submit()" 
                                class="flex-1 sm:flex-initial py-2 pl-3.5 pr-8 text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl text-slate-700 focus:outline-none focus:bg-white focus:border-[#1D82B8] transition cursor-pointer">
                                <option value="terbaru" {{ request('sort') == 'terbaru' ? 'selected' : '' }}>Urutkan: Terbaru</option>
                                <option value="judul" {{ request('sort') == 'judul' ? 'selected' : '' }}>Judul (A-Z)</option>
                                <option value="kondisi" {{ request('sort') == 'kondisi' ? 'selected' : '' }}>Kondisi Terbaik</option>
                            </select>
                        </div>
                    </form>
                </div>

                <!-- Grid Diperbanyak: 2 (mobile), 3 (sm), 4 (md/lg), 5 (xl), 6 (2xl) -->
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-4 xl:grid-cols-5 2xl:grid-cols-6 gap-3.5">
                    
                    @forelse($books as $book)
                    <div class="bg-white rounded-xl border border-slate-200/80 shadow-2xs hover:shadow-md hover:border-slate-300/80 transition duration-200 flex flex-col overflow-hidden group">
                        <div class="relative aspect-[3/4] bg-slate-100 overflow-hidden p-1.5 flex items-center justify-center">
                            @if($book->cover_image)
                                <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" class="w-full h-full object-contain rounded-lg transform group-hover:scale-105 transition duration-500">
                            @else
                                <div class="w-full h-full bg-slate-200 rounded-lg flex items-center justify-center text-slate-400">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                </div>
                            @endif
                            
                            <span class="absolute top-2.5 left-2.5 bg-white/95 backdrop-blur-sm text-[#1D82B8] text-[9px] font-bold px-2 py-0.5 rounded-md shadow-2xs">{{ $book->level }}</span>
                            
                            @if($book->status == 'Tersedia')
                                <span class="absolute top-2.5 right-2.5 bg-emerald-500 text-white text-[9px] font-bold px-2 py-0.5 rounded-md shadow-2xs">Tersedia</span>
                            @else
                                <span class="absolute top-2.5 right-2.5 bg-slate-600 text-white text-[9px] font-bold px-2 py-0.5 rounded-md shadow-2xs">Diambil</span>
                            @endif
                        </div>
                        <div class="p-3 flex-grow flex flex-col">
                            <h3 class="text-xs font-bold text-slate-900 leading-snug mb-1 line-clamp-2">{{ $book->title }}</h3>
                            <p class="text-[11px] text-slate-500 mb-2 truncate">{{ $book->category }} • {{ $book->condition }}</p>
                            <div class="mt-auto pt-2 border-t border-slate-100 flex items-center gap-1.5 text-[10px] text-slate-500">
                                <span class="w-4 h-4 rounded-full bg-sky-100 text-[#1D82B8] font-bold text-[9px] flex items-center justify-center shrink-0">
                                    {{ strtoupper(substr($book->user->name, 0, 2)) }}
                                </span>
                                <span class="truncate">{{ explode(' ', trim($book->user->name))[0] }} • {{ $book->user->city ?? 'Lokasi tidak diketahui' }}</span>
                            </div>
                        </div>
                        <div class="px-3 pb-3 flex gap-1.5">
                            @if($book->status == 'Tersedia')
                                @if(Auth::id() !== $book->user_id)
                                    @php
                                        $alreadyClaimed = \App\Models\Claim::where('book_id', $book->id)
                                            ->where('user_id', Auth::id())
                                            ->whereIn('status', ['Menunggu', 'Disetujui'])
                                            ->exists();
                                    @endphp

                                    @if($alreadyClaimed)
                                        <button type="button" disabled
                                            class="w-full bg-slate-200 text-slate-500 text-[11px] font-semibold py-2 rounded-lg cursor-not-allowed">
                                            Sudah Diklaim
                                        </button>
                                    @else
                                        <button type="button" onclick="openClaimModal({{ $book->id }}, '{{ addslashes($book->title) }}', '{{ $book->level }}', '{{ $book->category }}', '{{ $book->cover_image }}')" class="flex-1 bg-[#1D82B8] hover:bg-[#156591] text-white text-[11px] font-semibold py-2 rounded-lg transition cursor-pointer">
                                            Ajukan Klaim
                                        </button>
                                        <button type="button" class="px-2 bg-slate-50 hover:bg-slate-100 border border-slate-200 text-slate-600 hover:text-[#1D82B8] rounded-lg transition cursor-pointer" title="Hubungi Pemilik">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                                        </button>
                                    @endif
                                @else
                                    <div class="w-full bg-slate-50 border border-slate-200 text-slate-500 text-[11px] font-semibold py-2 rounded-lg text-center flex items-center justify-center gap-1 cursor-default">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                                        Milik Anda
                                    </div>
                                @endif
                            @else
                                <button type="button" disabled class="w-full bg-slate-100 text-slate-400 text-[11px] font-semibold py-2 rounded-lg cursor-not-allowed">
                                    Sudah Diambil
                                </button>
                            @endif
                        </div>
                    </div>
                    @empty
                    <div class="col-span-full bg-white rounded-2xl border border-slate-200 p-8 text-center text-slate-500">
                        Belum ada buku yang cocok dengan filter ini.
                    </div>
                    @endforelse

                </div>
            </div>

            <div class="lg:w-1/4 xl:w-1/5 flex flex-col gap-6">

                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs p-5">
                    <div class="flex items-center justify-between mb-1">
                        <h3 class="text-base font-bold text-slate-900">Permintaan Klaim</h3>
                        @if(isset($incomingClaims) && $incomingClaims->count() > 0)
                            <span class="bg-amber-100 text-amber-700 text-[11px] font-bold px-2 py-0.5 rounded-md">{{ $incomingClaims->count() }} Baru</span>
                        @endif
                    </div>
                    <p class="text-xs text-slate-500 mb-5">Status pengajuan klaim bukumu</p>

                    <div class="space-y-4">
                        @forelse($incomingClaims ?? [] as $claim)
                        <div class="p-3.5 rounded-xl bg-slate-50/80 border border-slate-100">
                            <div class="flex items-start gap-3">
                                <div class="w-9 h-9 rounded-full bg-[#1D82B8]/10 text-[#1D82B8] font-bold text-xs flex items-center justify-center shrink-0">
                                    {{ strtoupper(substr($claim->user->name, 0, 2)) }}
                                </div>
                                <div class="flex-grow min-w-0">
                                    <p class="text-sm font-bold text-slate-800 leading-tight truncate">
                                        @if($claim->user_id == Auth::id())
                                            Klaim Anda
                                        @else
                                            {{ $claim->user->name }}
                                        @endif
                                    </p>
                                    <p class="text-xs text-slate-600 mt-0.5 truncate">{{ $claim->book->title }}</p>
                                    
                                    @if($claim->status == 'Menunggu')
                                        <span class="text-[10px] text-amber-700 bg-amber-100/80 inline-block px-2 py-0.5 rounded-md mt-1.5 font-semibold">Menunggu</span>
                                    @elseif($claim->status == 'Disetujui')
                                        <span class="text-[10px] text-green-700 bg-green-100/80 inline-block px-2 py-0.5 rounded-md mt-1.5 font-semibold">Disetujui</span>
                                    @else
                                        <span class="text-[10px] text-red-700 bg-red-100/80 inline-block px-2 py-0.5 rounded-md mt-1.5 font-semibold">Ditolak</span>
                                    @endif
                                </div>
                            </div>

                            @if($claim->book->user_id == Auth::id() && $claim->status == 'Menunggu')
                            <div class="flex gap-2 mt-3 pt-3 border-t border-slate-200/60">
                                <form action="{{ route('claims.approve', $claim->id) }}" method="POST" class="flex-1">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="w-full bg-[#1D82B8] hover:bg-[#156591] text-white text-xs font-semibold py-2 rounded-lg transition cursor-pointer">
                                        Setujui
                                    </button>
                                </form>
                                <form action="{{ route('claims.reject', $claim->id) }}" method="POST" class="flex-1">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="w-full bg-white border border-red-200 text-red-600 hover:bg-red-50 text-xs font-semibold py-2 rounded-lg transition cursor-pointer">
                                        Tolak
                                    </button>
                                </form>
                            </div>
                            @endif
                        </div>
                        @empty
                        <div class="text-center py-4 text-xs text-slate-500">
                            Tidak ada permintaan klaim masuk.
                        </div>
                        @endforelse
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-2xs p-5">
                    <h3 class="text-base font-bold text-slate-900 mb-1">Kotak Donasi Terdekat</h3>
                    <p class="text-xs text-slate-500 mb-4">Titik penyerahan buku di sekitar lokasimu</p>

                    <div id="location-loading" class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-center gap-2 text-sm text-slate-500">
                        <svg class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        Mendeteksi lokasi...
                    </div>

                    <div id="location-denied" class="hidden p-3.5 rounded-xl bg-amber-50 border border-amber-200 flex-col items-start gap-2">
                        <div class="flex items-center gap-2 text-amber-800 font-semibold text-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                            Lokasi Tidak Aktif
                        </div>
                        <p class="text-xs text-amber-700">Izinkan akses lokasi di browser Anda untuk melihat kotak donasi terdekat.</p>
                    </div>

                    <div id="location-results" class="hidden">
                        <div id="map" class="w-full h-40 rounded-xl mb-3 z-0 border border-slate-200"></div>
                        <div id="box-list" class="space-y-2">
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const loadingEl = document.getElementById('location-loading');
        const deniedEl = document.getElementById('location-denied');
        const resultsEl = document.getElementById('location-results');
        const mapEl = document.getElementById('map');
        const listEl = document.getElementById('box-list');

        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                function (position) {
                    const userLat = position.coords.latitude;
                    const userLng = position.coords.longitude;

                    loadingEl.classList.add('hidden');
                    resultsEl.classList.remove('hidden');

                    const map = L.map('map').setView([userLat, userLng], 13);
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '© OpenStreetMap'
                    }).addTo(map);

                    L.marker([userLat, userLng]).addTo(map)
                        .bindPopup("<b>Lokasi Anda</b>").openPopup();

                    fetch(`/donation-boxes/nearest?lat=${userLat}&lng=${userLng}`)
                        .then(response => response.json())
                        .then(data => {
                            if(data.length === 0) {
                                listEl.innerHTML = '<p class="text-xs text-slate-500 text-center py-2">Tidak ada kotak donasi dalam radius 50km.</p>';
                                return;
                            }

                            data.forEach(box => {
                                L.marker([box.latitude, box.longitude]).addTo(map)
                                    .bindPopup(`<b>${box.name}</b><br>${box.address}<br>${box.distance.toFixed(1)} km`);

                                listEl.innerHTML += `
                                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 flex items-start gap-3">
                                        <div class="w-8 h-8 rounded-lg bg-amber-100 flex items-center justify-center text-amber-700 shrink-0">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                                        </div>
                                        <div class="flex-grow">
                                            <p class="text-sm font-bold text-slate-800 leading-tight">${box.name}</p>
                                            <p class="text-xs text-slate-600 mt-0.5">${box.address}</p>
                                            <p class="text-[11px] text-amber-700 font-medium mt-1">${box.distance.toFixed(1)} km dari lokasimu</p>
                                        </div>
                                    </div>
                                `;
                            });
                        })
                        .catch(error => {
                            console.error('Error fetching nearest boxes:', error);
                        });
                },
                function (error) {
                    loadingEl.classList.add('hidden');
                    deniedEl.classList.remove('hidden');
                    deniedEl.classList.add('flex');
                }
            );
        } else {
            loadingEl.classList.add('hidden');
            deniedEl.classList.remove('hidden');
            deniedEl.classList.add('flex');
            deniedEl.querySelector('p').innerText = 'Browser Anda tidak mendukung fitur lokasi.';
        }
    });
</script>
@endpush
