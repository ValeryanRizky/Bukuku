<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - BukuKu.id</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')

</head>

<body class="min-h-screen bg-[#F8FAFC] text-slate-800 font-['Plus_Jakarta_Sans',sans-serif] flex flex-col">

    <nav class="w-full bg-white/95 backdrop-blur-md border-b border-slate-200/70 sticky top-0 z-40">
        <div
            class="w-full max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-10 h-[76px] grid grid-cols-[auto_1fr_auto] items-center gap-4">

            <div class="flex items-center justify-start shrink-0 gap-3">
                <a href="{{ route('dashboard') }}"
                    class="flex items-center gap-2.5 text-slate-900 font-extrabold text-xl">
                    <svg class="w-8 h-8 text-[#1D82B8] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.5">
                        <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                        <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                        <path d="M12 7c-1.5-2-4-2-4 0 0 1.5 4 4 4 4s4-2.5 4-4c0-2-2.5-2-4 0z" fill="#1D82B8"
                            stroke="none" />
                    </svg>
                    <span class="hidden sm:block tracking-tight">BukuKu.id</span>
                </a>
            </div>

            <div class="hidden md:flex items-center justify-center gap-2 w-full">
                <a href="{{ route('dashboard') }}"
                    class="{{ request()->routeIs('dashboard') ? 'bg-[#1D82B8] text-white shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/80 border border-transparent' }} px-4 lg:px-5 py-2.5 rounded-xl text-sm font-semibold whitespace-nowrap transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    Jelajah Buku
                </a>
                <a href="{{ route('donations.index') }}"
                    class="{{ request()->routeIs('donations.*') ? 'bg-[#1D82B8] text-white shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/80 border border-transparent' }} px-3.5 lg:px-4 py-2.5 rounded-xl text-sm font-semibold transition flex items-center gap-2 whitespace-nowrap">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                    </svg>
                    Donasi Saya
                    <span
                        class="{{ request()->routeIs('donations.*') ? 'bg-white/20 text-white' : 'bg-slate-200/80 text-slate-700' }} text-[11px] font-bold px-2 py-0.5 rounded-md">{{ $navDonationCount }}</span>
                </a>
                <a href="{{ route('claims.index') }}"
                    class="{{ request()->routeIs('claims.*') ? 'bg-[#1D82B8] text-white shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/80 border border-transparent' }} px-3.5 lg:px-4 py-2.5 rounded-xl text-sm font-semibold transition flex items-center gap-2 whitespace-nowrap">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    Permintaan Klaim
                    <span
                        class="{{ request()->routeIs('claims.*') ? 'bg-white/20 text-white' : 'bg-amber-100 text-amber-700' }} text-[11px] font-bold px-2 py-0.5 rounded-md">{{ $navClaimCount }}</span>
                </a>
            </div>

            <div class="flex items-center justify-end gap-3 shrink-0">

                <form action="{{ route('dashboard') }}" method="GET"
                    class="relative w-[240px] xl:w-[320px] hidden lg:block">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </span>
                    <input type="text" name="search" id="search-input" value="{{ request('search') }}"
                        placeholder="Cari judul buku, mata kuliah..."
                        class="w-full pl-10 pr-10 py-2.5 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:border-[#1D82B8] focus:ring-2 focus:ring-[#1D82B8]/15 transition placeholder:text-slate-400 shadow-sm">
                    <span class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none">
                        <kbd
                            class="hidden xl:inline-block bg-slate-100 border border-slate-200 text-slate-400 text-[10px] font-mono px-1.5 py-0.5 rounded">/</kbd>
                    </span>
                </form>

                <button type="button" onclick="openPostModal()"
                    class="hidden sm:inline-flex items-center gap-2 bg-[#1D82B8] hover:bg-[#156591] text-white text-sm font-semibold px-4 lg:px-5 py-2.5 rounded-xl transition shadow-sm whitespace-nowrap shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>Posting Buku Baru</span>
                </button>

                <div class="h-6 w-px bg-slate-200 hidden sm:block mx-1"></div>

                <div class="relative shrink-0" id="profile-dropdown-container">
                    <button type="button" onclick="toggleDropdown()"
                        class="flex items-center gap-2 cursor-pointer py-1.5 px-2 rounded-xl hover:bg-slate-100/80 transition focus:outline-none">
                        <div
                            class="w-9 h-9 rounded-full bg-[#1D82B8] text-white flex items-center justify-center font-bold text-xs shadow-sm shrink-0">
                            {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                        </div>
                        <p class="text-xs font-bold hidden sm:block text-slate-700">
                            {{ explode(' ', trim(Auth::user()->name))[0] }}
                        </p>
                        <svg id="dropdown-arrow"
                            class="w-4 h-4 text-slate-400 hidden sm:block transition-transform duration-200" fill="none"
                            stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div id="profile-dropdown-menu"
                        class="hidden absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-[0_10px_40px_rgba(0,0,0,0.08)] border border-slate-200/60 py-2 z-50 transform origin-top-right transition-all">
                        <div class="px-4 py-3 border-b border-slate-100 mb-2">
                            <p class="text-sm font-bold text-slate-800">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-slate-500 truncate">{{ Auth::user()->email }}</p>
                        </div>
                        <a href="{{ route('profile.index') }}"
                            class="flex items-center gap-3 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 hover:text-[#1D82B8] transition">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            Profil Saya
                        </a>
                        <a href="{{ route('donations.index') }}"
                            class="flex items-center gap-3 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 hover:text-[#1D82B8] transition">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                            Donasi Saya
                        </a>
                        <div class="h-px bg-slate-100 my-2"></div>
                        <form action="{{ route('logout') }}" method="POST" class="w-full">
                            @csrf
                            <button type="submit"
                                class="w-full text-left flex items-center gap-3 px-4 py-2.5 text-sm font-semibold text-red-600 hover:bg-red-50 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-grow">
        @yield('content')
    </main>

    <x-post-book-modal />
    <x-claim-book-modal />

    <script>
        function toggleDropdown() {
            const menu = document.getElementById('profile-dropdown-menu');
            const arrow = document.getElementById('dropdown-arrow');

            if (menu.classList.contains('hidden')) {
                menu.classList.remove('hidden');
                setTimeout(() => {
                    menu.classList.add('opacity-100', 'scale-100');
                    menu.classList.remove('opacity-0', 'scale-95');
                }, 10);
                arrow.classList.add('rotate-180');
            } else {
                menu.classList.add('hidden');
                menu.classList.remove('opacity-100', 'scale-100');
                menu.classList.add('opacity-0', 'scale-95');
                arrow.classList.remove('rotate-180');
            }
        }

        window.addEventListener('click', function (e) {
            const container = document.getElementById('profile-dropdown-container');
            const menu = document.getElementById('profile-dropdown-menu');
            const arrow = document.getElementById('dropdown-arrow');

            if (container && !container.contains(e.target)) {
                if (!menu.classList.contains('hidden')) {
                    menu.classList.add('hidden');
                    menu.classList.remove('opacity-100', 'scale-100');
                    menu.classList.add('opacity-0', 'scale-95');
                    arrow.classList.remove('rotate-180');
                }
            }
        });

        document.addEventListener('DOMContentLoaded', function () {
            @if($errors->any())
                if (typeof openPostModal === 'function') {
                    openPostModal();
                }
            @endif

            let typingTimer;
            const doneTypingInterval = 500;
            const searchInput = document.getElementById('search-input');

            if (searchInput) {
                searchInput.addEventListener('input', function () {
                    clearTimeout(typingTimer);
                    typingTimer = setTimeout(function () {
                        searchInput.form.submit();
                    }, doneTypingInterval);
                });
            }
        });
    </script>
    @stack('scripts')
</body>

</html>