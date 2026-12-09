<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'VibeEnglish — Klub Bahasa Inggris')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; }
        /* Smooth hover-expandable desktop sidebar */
        .vibe-sidebar {
            width: 72px;
            transition: width 240ms cubic-bezier(0.4, 0, 0.2, 1);
        }
        .vibe-sidebar:hover {
            width: 260px;
        }
        .vibe-sidebar .sidebar-label {
            opacity: 0;
            max-width: 0;
            overflow: hidden;
            white-space: nowrap;
            transition: opacity 180ms ease, max-width 240ms ease, transform 150ms ease;
        }
        .vibe-sidebar:hover .sidebar-label {
            opacity: 1;
            max-width: 180px;
        }
    </style>
</head>
<body class="bg-[#f8f6f1] text-[#1e293b] min-h-screen antialiased">
@auth
    @php
        $homeRoute = auth()->user()->isAdmin() ? route('admin.dashboard') : route('student.dashboard');
        $navItems = auth()->user()->isAdmin()
            ? [
                ['label' => 'Dashboard', 'href' => route('admin.dashboard'), 'active' => request()->routeIs('admin.dashboard'), 'icon' => 'dashboard'],
                ['label' => 'Siswa', 'href' => route('admin.students'), 'active' => request()->routeIs('admin.students'), 'icon' => 'users'],
                ['label' => 'Jadwal', 'href' => route('admin.schedules'), 'active' => request()->routeIs('admin.schedules*') || request()->routeIs('admin.attendance*'), 'icon' => 'calendar'],
                ['label' => 'Materi', 'href' => route('admin.materials'), 'active' => request()->routeIs('admin.materials*'), 'icon' => 'book'],
                ['label' => 'Tugas', 'href' => route('admin.assignments'), 'active' => request()->routeIs('admin.assignments*'), 'icon' => 'clipboard'],
                ['label' => 'Pengumuman', 'href' => route('admin.announcements'), 'active' => request()->routeIs('admin.announcements*'), 'icon' => 'megaphone'],
                ['label' => 'Kuis', 'href' => route('admin.games'), 'active' => request()->routeIs('admin.games*'), 'icon' => 'puzzle'],
            ]
            : [
                ['label' => 'Dashboard', 'href' => route('student.dashboard'), 'active' => request()->routeIs('student.dashboard'), 'icon' => 'dashboard'],
                ['label' => 'Jadwal', 'href' => route('student.schedules'), 'active' => request()->routeIs('student.schedules'), 'icon' => 'calendar'],
                ['label' => 'Materi', 'href' => route('student.materials'), 'active' => request()->routeIs('student.materials'), 'icon' => 'book'],
                ['label' => 'Tugas', 'href' => route('student.assignments'), 'active' => request()->routeIs('student.assignments'), 'icon' => 'clipboard'],
                ['label' => 'Kuis', 'href' => route('student.games'), 'active' => request()->routeIs('student.games*'), 'icon' => 'puzzle'],
            ];
    @endphp

    <div class="min-h-screen flex flex-col md:flex-row bg-[#efeae0]">
        {{-- Desktop Hover-Expandable Sidebar --}}
        <aside class="vibe-sidebar hidden md:flex md:flex-col justify-between bg-[#efeae0] px-3 py-4 shrink-0 sticky top-0 h-screen overflow-hidden select-none z-30">
            <div class="flex flex-col flex-1 overflow-y-auto overflow-x-hidden">
                <a href="{{ $homeRoute }}" class="flex items-center gap-2.5 px-1 py-1" aria-label="VibeEnglish, beranda">
                    <span class="w-10 h-10 rounded-[14px] bg-[#14283f] flex items-center justify-center shadow-sm shrink-0">
                        <svg viewBox="0 0 48 48" class="w-8 h-8" fill="none" aria-hidden="true">
                            <path d="M8.5 14.5c5-2.3 10.1-1.6 15.5 1.9v20c-5.3-3.2-10.4-3.9-15.5-1.8v-20.1Z" stroke="#f4d28a" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M39.5 14.5c-5-2.3-10.1-1.6-15.5 1.9v20c5.3-3.2 10.4-3.9 15.5-1.8v-20.1Z" stroke="#fffdf8" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M13 21c2-.5 4-.3 6 .5M13 26c2-.5 4-.3 6 .5m16-5c-2-.5-4-.3-6 .5m6 4.5c-2-.5-4-.3-6 .5" stroke="#fffdf8" stroke-width="1.7" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <div class="sidebar-label">
                        <span class="font-extrabold text-lg tracking-tight text-[#14283f]">vibe</span><span class="font-bold text-lg tracking-tight text-[#b77d35]">english</span>
                    </div>
                </a>

                <nav class="mt-8 flex flex-col gap-1.5">
                    @foreach($navItems as $item)
                        <a href="{{ $item['href'] }}"
                           title="{{ $item['label'] }}"
                           class="group/link flex items-center gap-3 px-2.5 py-2.5 rounded-xl transition {{ $item['active'] ? 'bg-[#14283f] text-white font-semibold shadow-sm' : 'text-[#334155] hover:bg-white/70 hover:text-[#14283f]' }}">
                            <span class="shrink-0 flex items-center justify-center w-6 h-6">
                                @switch($item['icon'])
                                    @case('dashboard')
                                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
                                        @break
                                    @case('users')
                                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                        @break
                                    @case('calendar')
                                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/></svg>
                                        @break
                                    @case('book')
                                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                                        @break
                                    @case('clipboard')
                                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="8" height="4" x="8" y="2" rx="1" ry="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="M12 11h4"/><path d="M12 16h4"/><path d="M8 11h.01"/><path d="M8 16h.01"/></svg>
                                        @break
                                    @case('megaphone')
                                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 11 18-5v12L3 14v-3z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/></svg>
                                        @break
                                    @case('puzzle')
                                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19.439 7.85c-.049.322.059.648.289.878l1.568 1.568c.47.47.706 1.087.706 1.704s-.235 1.233-.706 1.704l-1.611 1.611a.98.98 0 0 1-.837.276c-.47-.07-.802-.48-.968-.925a2.501 2.501 0 1 0-3.214 3.214c.446.166.855.497.925.968a.979.979 0 0 1-.276.837l-1.61 1.61a2.404 2.404 0 0 1-1.705.707 2.402 2.402 0 0 1-1.704-.706l-1.568-1.568a1.026 1.026 0 0 0-.877-.29c-.493.074-.84.504-1.02.968a2.5 2.5 0 1 1-3.237-3.237c.464-.18.894-.527.967-1.02a1.026 1.026 0 0 0-.289-.877l-1.568-1.568A2.402 2.402 0 0 1 1.998 12c0-.617.236-1.234.706-1.704L4.23 8.77c.24-.24.581-.353.917-.303.515.077.877.528 1.073 1.01a2.5 2.5 0 1 0 3.259-3.259c-.482-.196-.933-.558-1.01-1.073-.05-.336.062-.676.303-.917l1.525-1.525A2.402 2.402 0 0 1 12 1.998c.617 0 1.234.236 1.704.706l1.568 1.568c.23.23.556.338.877.29.493-.074.84-.504 1.02-.968a2.5 2.5 0 1 1 3.237 3.237c-.464.18-.894.527-.967 1.02Z"/></svg>
                                        @break
                                @endswitch
                            </span>
                            <span class="sidebar-label text-sm group-hover/link:translate-x-1">{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </nav>
            </div>

            <div class="pt-4 border-t border-[#dfd9cc] space-y-2">
                <div class="flex items-center gap-3 px-2 py-1.5">
                    <span class="w-8 h-8 rounded-full bg-[#14283f] text-[#f4d28a] text-xs font-bold flex items-center justify-center shrink-0">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </span>
                    <div class="sidebar-label leading-tight">
                        <p class="text-xs font-semibold text-[#14283f] truncate">{{ auth()->user()->name }}</p>
                        <p class="text-[11px] text-slate-500 truncate">
                            {{ auth()->user()->isAdmin() ? 'Pembina' : auth()->user()->class_name . ' · ' . auth()->user()->points . ' pts' }}
                        </p>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" title="Keluar" class="group/link w-full flex items-center gap-3 px-2.5 py-2 rounded-xl text-rose-700 hover:bg-rose-100/70 transition">
                        <span class="shrink-0 flex items-center justify-center w-6 h-6">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>
                        </span>
                        <span class="sidebar-label text-sm font-medium group-hover/link:translate-x-1">Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Mobile Top Bar + Full-Screen Slide-In Sidebar --}}
        <div class="md:hidden bg-[#efeae0] border-b border-[#e2dcd0] px-4 py-3 flex items-center justify-between sticky top-0 z-30">
            <a href="{{ $homeRoute }}" class="flex items-center gap-2.5" aria-label="VibeEnglish, beranda">
                <span class="w-9 h-9 rounded-[12px] bg-[#14283f] flex items-center justify-center shadow-sm">
                    <svg viewBox="0 0 48 48" class="w-7 h-7" fill="none" aria-hidden="true">
                        <path d="M8.5 14.5c5-2.3 10.1-1.6 15.5 1.9v20c-5.3-3.2-10.4-3.9-15.5-1.8v-20.1Z" stroke="#f4d28a" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M39.5 14.5c-5-2.3-10.1-1.6-15.5 1.9v20c5.3-3.2 10.4-3.9 15.5-1.8v-20.1Z" stroke="#fffdf8" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M13 21c2-.5 4-.3 6 .5M13 26c2-.5 4-.3 6 .5m16-5c-2-.5-4-.3-6 .5m6 4.5c-2-.5-4-.3-6 .5" stroke="#fffdf8" stroke-width="1.7" stroke-linecap="round"/>
                    </svg>
                </span>
                <div>
                    <span class="font-extrabold text-base tracking-tight text-[#14283f]">vibe</span><span class="font-bold text-base tracking-tight text-[#b77d35]">english</span>
                </div>
            </a>

            <button type="button" id="mobile-sidebar-open" aria-label="Buka menu" class="p-2 rounded-lg text-[#14283f] hover:bg-white/70 transition">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/></svg>
            </button>
        </div>

        <div id="mobile-sidebar-drawer" class="fixed inset-0 z-50 bg-white p-6 flex flex-col justify-between -translate-x-full opacity-0 pointer-events-none transition-all duration-300 ease-in-out md:hidden">
            <div>
                <div class="flex items-center justify-between mb-8">
                    <a href="{{ $homeRoute }}" class="flex items-center gap-2.5">
                        <span class="w-10 h-10 rounded-[14px] bg-[#14283f] flex items-center justify-center shadow-sm">
                            <svg viewBox="0 0 48 48" class="w-8 h-8" fill="none" aria-hidden="true">
                                <path d="M8.5 14.5c5-2.3 10.1-1.6 15.5 1.9v20c-5.3-3.2-10.4-3.9-15.5-1.8v-20.1Z" stroke="#f4d28a" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M39.5 14.5c-5-2.3-10.1-1.6-15.5 1.9v20c5.3-3.2 10.4-3.9 15.5-1.8v-20.1Z" stroke="#fffdf8" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M13 21c2-.5 4-.3 6 .5M13 26c2-.5 4-.3 6 .5m16-5c-2-.5-4-.3-6 .5m6 4.5c-2-.5-4-.3-6 .5" stroke="#fffdf8" stroke-width="1.7" stroke-linecap="round"/>
                            </svg>
                        </span>
                        <div>
                            <span class="font-extrabold text-lg tracking-tight text-[#14283f]">vibe</span><span class="font-bold text-lg tracking-tight text-[#b77d35]">english</span>
                        </div>
                    </a>
                    <button type="button" id="mobile-sidebar-close" aria-label="Tutup menu" class="p-2 rounded-lg text-slate-600 hover:bg-slate-100">
                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                    </button>
                </div>

                <nav class="flex flex-col gap-1.5">
                    @foreach($navItems as $item)
                        <a href="{{ $item['href'] }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition {{ $item['active'] ? 'bg-[#14283f] text-white font-semibold' : 'text-slate-700 hover:bg-[#f8f6f1]' }}">
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </nav>
            </div>

            <div class="pt-4 border-t border-[#e6e1d6] space-y-3">
                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 rounded-full bg-[#14283f] text-[#f4d28a] text-xs font-bold flex items-center justify-center">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </span>
                    <div class="leading-tight">
                        <p class="text-sm font-semibold text-[#14283f]">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-slate-500">
                            {{ auth()->user()->isAdmin() ? 'Pembina' : auth()->user()->class_name . ' · ' . auth()->user()->points . ' pts' }}
                        </p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-rose-50 text-rose-700 text-sm font-semibold hover:bg-rose-100 transition">Keluar</button>
                </form>
            </div>
        </div>

        {{-- Main Content Shell --}}
        <div class="flex-1 min-w-0 flex flex-col bg-[#f8f6f1] md:rounded-tl-2xl md:border-l md:border-t md:border-[#e2dcd0] md:mt-2">
            <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-7">
                @if(session('success'))
                    <div class="mb-5 px-4 py-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-5 px-4 py-3 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="border-t border-[#e6e1d6] py-4 text-center text-xs text-slate-400">
                &copy; {{ date('Y') }} VibeEnglish
            </footer>
        </div>
    </div>

    <script>
        (function () {
            const openBtn = document.getElementById('mobile-sidebar-open');
            const closeBtn = document.getElementById('mobile-sidebar-close');
            const drawer = document.getElementById('mobile-sidebar-drawer');
            if (!openBtn || !closeBtn || !drawer) return;

            function setDrawer(open) {
                drawer.classList.toggle('-translate-x-full', !open);
                drawer.classList.toggle('opacity-0', !open);
                drawer.classList.toggle('pointer-events-none', !open);
                drawer.classList.toggle('translate-x-0', open);
                drawer.classList.toggle('opacity-100', open);
            }

            openBtn.addEventListener('click', () => setDrawer(true));
            closeBtn.addEventListener('click', () => setDrawer(false));
        })();
    </script>
@else
    <div class="min-h-screen flex flex-col">
        <header class="bg-white border-b border-[#e6e1d6] sticky top-0 z-30">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 py-3 flex items-center justify-between gap-4">
                <a href="{{ route('landing') }}" class="flex items-center gap-2.5 shrink-0" aria-label="VibeEnglish, beranda">
                    <span class="w-10 h-10 rounded-[14px] bg-[#14283f] flex items-center justify-center shadow-sm">
                        <svg viewBox="0 0 48 48" class="w-8 h-8" fill="none" aria-hidden="true">
                            <path d="M8.5 14.5c5-2.3 10.1-1.6 15.5 1.9v20c-5.3-3.2-10.4-3.9-15.5-1.8v-20.1Z" stroke="#f4d28a" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M39.5 14.5c-5-2.3-10.1-1.6-15.5 1.9v20c5.3-3.2 10.4-3.9 15.5-1.8v-20.1Z" stroke="#fffdf8" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M13 21c2-.5 4-.3 6 .5M13 26c2-.5 4-.3 6 .5m16-5c-2-.5-4-.3-6 .5m6 4.5c-2-.5-4-.3-6 .5" stroke="#fffdf8" stroke-width="1.7" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <div>
                        <span class="font-extrabold text-lg tracking-tight text-[#14283f]">vibe</span><span class="font-bold text-lg tracking-tight text-[#b77d35]">english</span>
                    </div>
                </a>

                <div class="flex items-center gap-3">
                    <a href="{{ route('login') }}" class="text-sm font-medium text-slate-600 hover:text-[#14283f] px-2 py-1.5">Masuk</a>
                    <a href="{{ route('register') }}" class="text-sm font-semibold px-4 py-1.5 rounded-lg bg-[#14283f] text-white hover:bg-[#1e3a59] transition">Daftar</a>
                </div>
            </div>
        </header>

        <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 py-7">
            @if(session('success'))
                <div class="mb-5 px-4 py-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-5 px-4 py-3 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="border-t border-[#e6e1d6] bg-white py-4 text-center text-xs text-slate-400">
            &copy; {{ date('Y') }} VibeEnglish
        </footer>
    </div>
@endauth
</body>
</html>
