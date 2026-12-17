@extends('layouts.app')

@section('content')
    <div class="w-full max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10 py-8 lg:py-12">

        <div
            class="bg-gradient-to-r from-[#156591] via-[#1D82B8] to-[#38A3D1] rounded-[2rem] p-8 lg:p-10 mb-8 shadow-sm flex flex-col xl:flex-row justify-between items-start xl:items-center gap-8">

            <div>
                <span
                    class="inline-block bg-white/15 backdrop-blur-sm border border-white/25 text-white text-[11px] font-bold px-3 py-1 rounded-full mb-4">
                    MANAJEMEN KLAIM & DONASI
                </span>
                <h1 class="text-3xl lg:text-[2.5rem] font-extrabold text-white leading-tight tracking-tight mb-2">
                    Permintaan Klaim Buku</h1>
                <p class="text-sky-50/90 text-sm lg:text-base max-w-2xl">Kelola dan setujui permintaan buku dari pelajar &
                    mahasiswa yang membutuhkan, serta pantau status serah terima.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 w-full xl:w-auto shrink-0">
                <div
                    class="bg-white/95 backdrop-blur-md border border-white/60 rounded-2xl p-4 flex flex-col justify-between shadow-sm min-w-[160px]">
                    <div class="flex items-center justify-between mb-3">
                        <div class="w-8 h-8 rounded-lg bg-orange-100 flex items-center justify-center text-orange-500">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <span
                            class="text-2xl font-extrabold text-slate-900">{{ str_pad($incomingClaims->count(), 2, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <div>
                        <div class="text-sm font-bold text-slate-800">Klaim Menunggu</div>
                        <div class="text-[11px] text-orange-600 font-semibold mt-0.5">Butuh Persetujuan</div>
                    </div>
                </div>

                <div
                    class="bg-white/95 backdrop-blur-md border border-white/60 rounded-2xl p-4 flex flex-col justify-between shadow-sm min-w-[160px]">
                    <div class="flex items-center justify-between mb-3">
                        <div class="w-8 h-8 rounded-lg bg-blue-100 flex items-center justify-center text-blue-500">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <span
                            class="text-2xl font-extrabold text-slate-900">{{ str_pad($myClaims->count(), 2, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <div>
                        <div class="text-sm font-bold text-slate-800">Klaim Saya Ajukan</div>
                        <div class="text-[11px] text-blue-600 font-semibold mt-0.5">Diproses</div>
                    </div>
                </div>

                <div
                    class="bg-white/95 backdrop-blur-md border border-white/60 rounded-2xl p-4 flex flex-col justify-between shadow-sm min-w-[160px]">
                    <div class="flex items-center justify-between mb-3">
                        <div class="w-8 h-8 rounded-lg bg-green-100 flex items-center justify-center text-green-500">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                            </svg>
                        </div>
                        <span
                            class="text-2xl font-extrabold text-slate-900">{{ str_pad($completedClaims->count(), 2, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <div>
                        <div class="text-sm font-bold text-slate-800">Serah Terima Selesai</div>
                        <div class="text-[11px] text-green-600 font-semibold mt-0.5">Tersalurkan</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
            <div class="flex items-center bg-slate-100 p-1.5 rounded-xl border border-slate-200/80">
                <a href="{{ route('claims.index', ['tab' => 'incoming']) }}"
                    class="px-5 py-2.5 rounded-lg text-sm font-semibold transition {{ request('tab') == 'incoming' || !request('tab') ? 'bg-[#1D82B8] text-white shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-200/50' }}">
                    Klaim Masuk ({{ $incomingClaims->count() }})
                </a>
                <a href="{{ route('claims.index', ['tab' => 'my_claims']) }}"
                    class="px-5 py-2.5 rounded-lg text-sm font-semibold transition {{ request('tab') == 'my_claims' ? 'bg-[#1D82B8] text-white shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-200/50' }}">
                    Klaim Saya Ajukan ({{ $myClaims->count() }})
                </a>
                <a href="{{ route('claims.index', ['tab' => 'history']) }}"
                    class="px-5 py-2.5 rounded-lg text-sm font-semibold transition {{ request('tab') == 'history' ? 'bg-[#1D82B8] text-white shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-200/50' }}">
                    Riwayat Selesai ({{ $completedClaims->count() }})
                </a>
            </div>
        </div>

        <div class="space-y-4">
            @php
                $displayClaims = $incomingClaims;
                if (request('tab') == 'my_claims')
                    $displayClaims = $myClaims;
                if (request('tab') == 'history')
                    $displayClaims = $completedClaims;
            @endphp

            @forelse($displayClaims as $claim)
                <div
                    class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition p-5 lg:p-6 flex flex-col xl:flex-row gap-6 xl:items-center relative overflow-hidden">

                    <div
                        class="flex items-center gap-4 xl:w-[280px] shrink-0 border-b xl:border-b-0 xl:border-r border-slate-100 pb-4 xl:pb-0 xl:pr-6">
                        <div
                            class="w-14 h-14 rounded-full bg-[#1D82B8] text-white flex items-center justify-center font-bold text-lg shadow-sm shrink-0">
                            {{ strtoupper(substr($claim->user->name, 0, 2)) }}
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-slate-900">{{ $claim->user->name }}</h3>
                            <p class="text-xs text-slate-500 mt-0.5">{{ $claim->user->institution ?? 'Institusi tidak diatur' }}
                                • {{ $claim->user->city ?? 'Lokasi tidak diatur' }}</p>
                            <p class="text-[11px] text-slate-400 mt-1">{{ $claim->created_at->diffForHumans() }}</p>
                            <div
                                class="inline-flex items-center gap-1.5 bg-blue-50 text-blue-700 text-[10px] font-bold px-2 py-1 rounded mt-2 border border-blue-100">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd" />
                                </svg>
                                Pelajar Terverifikasi
                            </div>
                        </div>
                    </div>

                    <div class="flex-grow flex flex-col sm:flex-row gap-4">
                        @if($claim->book->cover_image)
                            <img src="{{ asset('storage/' . $claim->book->cover_image) }}" alt="{{ $claim->book->title }}"
                                class="w-16 h-24 object-cover rounded-lg shadow-sm shrink-0">
                        @else
                            <div class="w-16 h-24 bg-slate-100 rounded-lg flex items-center justify-center text-slate-400 shrink-0">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                        @endif

                        <div class="flex-grow">
                            <div class="flex flex-wrap items-center gap-2 mb-2">
                                <h4 class="text-base font-bold text-slate-900">{{ $claim->book->title }}</h4>
                                <span
                                    class="bg-slate-100 text-slate-600 text-[10px] font-bold px-2 py-0.5 rounded">{{ $claim->book->level }}
                                    - {{ $claim->book->category }}</span>
                                @if($claim->status == 'Menunggu')
                                    <span
                                        class="bg-amber-100 text-amber-700 text-[10px] font-bold px-2 py-0.5 rounded flex items-center gap-1">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> {{ $claim->status }}
                                    </span>
                                @elseif($claim->status == 'Disetujui')
                                    <span
                                        class="bg-green-100 text-green-700 text-[10px] font-bold px-2 py-0.5 rounded flex items-center gap-1">
                                        <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> {{ $claim->status }}
                                    </span>
                                @elseif($claim->status == 'Dikembalikan')
                                    <span
                                        class="bg-sky-100 text-sky-700 text-[10px] font-bold px-2 py-0.5 rounded flex items-center gap-1">
                                        <span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span> {{ $claim->status }}
                                    </span>
                                @else
                                    <span
                                        class="bg-red-100 text-red-700 text-[10px] font-bold px-2 py-0.5 rounded flex items-center gap-1">
                                        <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> {{ $claim->status }}
                                    </span>
                                @endif
                            </div>

                            <div class="bg-[#FFFBF2] border border-amber-100 rounded-lg p-3.5 mb-2">
                                <p class="text-xs text-slate-700 leading-relaxed">"{{ $claim->reason }}"</p>
                            </div>

                            <div class="inline-flex items-center gap-1.5 text-slate-500 text-xs">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                Alamat Pengambilan: {{ $claim->shipping_address }}
                            </div>
                        </div>
                    </div>

                    <div
                        class="flex flex-col gap-2.5 w-full xl:w-[220px] shrink-0 border-t xl:border-t-0 xl:border-l border-slate-100 pt-4 xl:pt-0 xl:pl-6 mt-auto">
                        @if($claim->status == 'Menunggu' && $claim->book->user_id == Auth::id())
                            <form action="{{ route('claims.approve', $claim->id) }}" method="POST" class="w-full">
                                @csrf
                                @method('PUT')
                                <button type="submit"
                                    class="w-full bg-[#1D82B8] hover:bg-[#156591] text-white text-sm font-semibold py-2.5 rounded-xl transition shadow-sm whitespace-nowrap cursor-pointer">
                                    Setujui Klaim
                                </button>
                            </form>
                            <form action="{{ route('claims.reject', $claim->id) }}" method="POST" class="w-full">
                                @csrf
                                @method('PUT')
                                <button type="submit"
                                    class="w-full bg-white border border-red-200 text-red-600 hover:bg-red-50 text-sm font-semibold py-2.5 rounded-xl transition shadow-sm whitespace-nowrap cursor-pointer">
                                    Tolak Permintaan
                                </button>
                            </form>
                        @endif

                        @if($claim->status == 'Disetujui' && ($claim->user_id == Auth::id() || $claim->book->user_id == Auth::id()))
                            <form action="{{ route('claims.return', $claim->id) }}" method="POST" class="w-full"
                                onsubmit="return confirm('Yakin ingin menandai buku ini sudah dikembalikan?')">
                                @csrf
                                @method('PUT')
                                <button type="submit"
                                    class="w-full bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold py-2.5 rounded-xl transition shadow-sm flex items-center justify-center gap-2 whitespace-nowrap cursor-pointer">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6" />
                                    </svg>
                                    Kembalikan Buku
                                </button>
                            </form>
                        @endif
                        @if($claim->status == 'Menunggu' && $claim->user_id == Auth::id())
                            <form action="{{ route('claims.destroy', $claim->id) }}" method="POST" class="w-full"
                                onsubmit="return confirm('Yakin ingin membatalkan permintaan klaim ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="w-full bg-white border border-red-200 text-red-600 hover:bg-red-50 text-sm font-semibold py-2.5 rounded-xl transition shadow-sm whitespace-nowrap cursor-pointer">
                                    Batalkan Request
                                </button>
                            </form>
                        @endif


                        <a href="https://wa.me/{{ $claim->user->phone }}" target="_blank"
                            class="w-full bg-[#25D366] hover:bg-[#20BD5A] text-white text-sm font-semibold py-2.5 rounded-xl transition shadow-sm flex items-center justify-center gap-2 whitespace-nowrap">
                            <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z" />
                            </svg>
                            Hubungi via WhatsApp
                        </a>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-slate-500">
                    Tidak ada data klaim untuk kategori ini.
                </div>
            @endforelse

        </div>

        <div class="mt-12 text-center text-sm text-slate-400 pb-4">
            © 2026 Bukuku - Platform Donasi Buku Terbesar di Indonesia - Semua Hak Dilindungi.
        </div>
    </div>
@endsection
