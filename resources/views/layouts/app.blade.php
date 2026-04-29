<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover, user-scalable=no">
    <meta name="theme-color" content="#0a0a0f">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">

    <title>{{ config('app.name', 'Mova') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    <style>
        :root {
            --bg-deep: #0a0a0f;
            --bg-card: #13131a;
            --bg-glass: rgba(255, 255, 255, 0.04);
            --bg-sidebar: #0f0f18;
            --border: rgba(255, 255, 255, 0.08);
            --accent: #6c63ff;
            --accent-2: #ff6584;
            --accent-glow: rgba(108, 99, 255, 0.35);
            --text-hi: #f0f0ff;
            --text-mid: #9898b8;
            --text-lo: #4a4a6a;
            --topbar-h: 56px;
            --bottomnav-h: 64px;
        }

        * {
            -webkit-tap-highlight-color: transparent;
            box-sizing: border-box;
        }

        html,
        body {
            height: 100%;
            width: 100%;
            overflow: hidden;
            overscroll-behavior: none;
            background: var(--bg-deep);
            font-family: 'DM Sans', sans-serif;
            color: var(--text-hi);
            -webkit-font-smoothing: antialiased;
            position: fixed;
        }

        .font-display {
            font-family: 'Syne', sans-serif;
        }

        /* ── Screen transitions ── */
        .screen-enter {
            animation: screenUp 0.4s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        @keyframes screenUp {
            from {
                opacity: 0;
                transform: translateY(28px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ── Splash animations ── */
        @keyframes splashLogo {
            0% {
                opacity: 0;
                transform: scale(0.7) translateY(20px);
            }

            60% {
                opacity: 1;
                transform: scale(1.05) translateY(-4px);
            }

            100% {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        @keyframes splashText {
            from {
                opacity: 0;
                transform: translateY(16px)
            }

            to {
                opacity: 1;
                transform: translateY(0)
            }
        }

        @keyframes splashBtn {
            from {
                opacity: 0;
                transform: translateY(24px)
            }

            to {
                opacity: 1;
                transform: translateY(0)
            }
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0)
            }

            50% {
                transform: translateY(-8px)
            }
        }

        @keyframes pulseRing {
            0% {
                transform: scale(0.9);
                opacity: .6
            }

            70%,
            100% {
                transform: scale(1.3);
                opacity: 0
            }
        }

        @keyframes orb1 {

            0%,
            100% {
                transform: translate(0, 0) scale(1)
            }

            33% {
                transform: translate(30px, -20px) scale(1.1)
            }

            66% {
                transform: translate(-20px, 15px) scale(.95)
            }
        }

        @keyframes orb2 {

            0%,
            100% {
                transform: translate(0, 0) scale(1)
            }

            33% {
                transform: translate(-25px, 30px) scale(1.05)
            }

            66% {
                transform: translate(20px, -15px) scale(1.1)
            }
        }

        .animate-splash-logo {
            animation: splashLogo .8s cubic-bezier(.22, 1, .36, 1) .2s both;
        }

        .animate-splash-text {
            animation: splashText .6s ease .8s both;
        }

        .animate-splash-sub {
            animation: splashText .6s ease 1.0s both;
        }

        .animate-splash-btn {
            animation: splashBtn .6s ease 1.3s both;
        }

        .animate-float {
            animation: float 4s ease-in-out infinite;
        }

        .animate-pulse-ring {
            animation: pulseRing 2s cubic-bezier(.215, .61, .355, 1) infinite;
        }

        .animate-orb1 {
            animation: orb1 12s ease-in-out infinite;
        }

        .animate-orb2 {
            animation: orb2 15s ease-in-out infinite;
        }

        /* ── Sidebar slide ── */
        @keyframes sidebarIn {
            from {
                transform: translateX(-100%)
            }

            to {
                transform: translateX(0)
            }
        }

        @keyframes sidebarOut {
            from {
                transform: translateX(0)
            }

            to {
                transform: translateX(-100%)
            }
        }

        .sidebar-open {
            animation: sidebarIn .32s cubic-bezier(.22, 1, .36, 1) both;
        }

        .sidebar-close {
            animation: sidebarOut .28s cubic-bezier(.55, 0, 1, .45) both;
        }

        /* ── Glass ── */
        .glass {
            background: var(--bg-glass);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid var(--border);
        }

        /* ── Primary button ── */
        .btn-primary {
            background: linear-gradient(135deg, var(--accent) 0%, #8b5cf6 100%);
            box-shadow: 0 0 32px var(--accent-glow), 0 4px 16px rgba(0, 0, 0, .4);
            transition: all .2s ease;
        }

        .btn-primary:active {
            transform: scale(.97);
            box-shadow: 0 0 16px var(--accent-glow);
        }

        /* ── Inputs ── */
        .mobile-input {
            background: var(--bg-glass);
            border: 1px solid var(--border);
            color: var(--text-hi);
            transition: border-color .2s, box-shadow .2s;
        }

        .mobile-input:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-glow);
        }

        .mobile-input::placeholder {
            color: var(--text-lo);
        }

        .field-error {
            background: rgba(255, 101, 132, .1);
            border-color: rgba(255, 101, 132, .5);
        }

        /* ── Safe area ── */
        .pt-safe {
            padding-top: max(env(safe-area-inset-top, 0px), 0px);
        }

        .pb-safe {
            padding-bottom: max(env(safe-area-inset-bottom, 0px), 8px);
        }

        /* ── Top bar ── */
        #app-topbar {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: var(--topbar-h);
            padding-top: env(safe-area-inset-top, 0px);
            z-index: 40;
            background: rgba(10, 10, 15, 0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-left: 16px;
            padding-right: 16px;
        }

        /* ── Bottom nav ── */
        #app-bottomnav {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: calc(var(--bottomnav-h) + env(safe-area-inset-bottom, 0px));
            padding-bottom: env(safe-area-inset-bottom, 0px);
            z-index: 40;
            background: rgba(13, 13, 22, 0.95);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border-top: 1px solid var(--border);
        }

        /* ── Main content area (between topbar + bottomnav) ── */
        #app-content {
            position: absolute;
            top: calc(var(--topbar-h) + env(safe-area-inset-top, 0px));
            bottom: calc(var(--bottomnav-h) + env(safe-area-inset-bottom, 0px));
            left: 0;
            right: 0;
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
        }

        /* ── Sidebar overlay ── */
        #sidebar-overlay {
            position: absolute;
            inset: 0;
            z-index: 50;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(2px);
        }

        /* ── Sidebar panel ── */
        #sidebar-panel {
            position: absolute;
            top: 0;
            bottom: 0;
            left: 0;
            width: 78%;
            max-width: 300px;
            z-index: 51;
            background: var(--bg-sidebar);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            padding-top: env(safe-area-inset-top, 0px);
            overflow-y: auto;
        }

        /* ── Splash & Auth: no topbar/bottomnav ── */
        body.no-chrome #app-topbar,
        body.no-chrome #app-bottomnav {
            display: none !important;
        }

        body.no-chrome #app-content {
            top: 0;
            bottom: 0;
        }

        /* ── Bottom nav active pip ── */
        .nav-pip {
            width: 4px;
            height: 4px;
            border-radius: 50%;
            background: var(--accent);
            margin: 2px auto 0;
        }

        /* ── Sidebar nav item ── */
        .sidebar-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 20px;
            border-radius: 14px;
            margin: 2px 12px;
            transition: background .15s;
            cursor: pointer;
        }

        .sidebar-item:active,
        .sidebar-item.active {
            background: rgba(108, 99, 255, 0.15);
        }

        .sidebar-item.active .sidebar-icon {
            color: var(--accent);
        }

        .sidebar-item.active .sidebar-label {
            color: var(--text-hi);
            font-weight: 600;
        }

        .sidebar-icon {
            width: 20px;
            height: 20px;
            color: var(--text-mid);
            flex-shrink: 0;
        }

        .sidebar-label {
            font-size: 14px;
            color: var(--text-mid);
        }

        /* ── Notification badge ── */
        .badge {
            min-width: 18px;
            height: 18px;
            border-radius: 9px;
            background: var(--accent-2);
            color: white;
            font-size: 10px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 4px;
        }

        /* ── Scrollbar hide ── */
        #app-content::-webkit-scrollbar,
        #sidebar-panel::-webkit-scrollbar {
            display: none;
        }

        #app-content,
        #sidebar-panel {
            scrollbar-width: none;
        }
    </style>
</head>

<body class="h-full overflow-hidden {{ request()->routeIs('splash') || request()->routeIs('auth') ? 'no-chrome' : '' }}">

    <div id="app" class="relative h-full w-full max-w-md mx-auto overflow-hidden"
        style="background: var(--bg-deep);"
        x-data="appShell()"
        @keydown.escape.window="sidebarOpen = false">

        {{-- ── Ambient orbs ── --}}
        <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
            <div class="animate-orb1 absolute -top-32 -right-32 w-80 h-80 rounded-full opacity-20"
                style="background:radial-gradient(circle,var(--accent) 0%,transparent 70%);"></div>
            <div class="animate-orb2 absolute -bottom-40 -left-40 w-96 h-96 rounded-full opacity-15"
                style="background:radial-gradient(circle,var(--accent-2) 0%,transparent 70%);"></div>
        </div>

        {{-- ════════════════════════════════════════
         TOP BAR  (hidden on splash/auth via .no-chrome)
    ════════════════════════════════════════ --}}
        <div id="app-topbar">
            {{-- Hamburger --}}
            <button @click="sidebarOpen = true"
                class="w-9 h-9 rounded-xl flex items-center justify-center"
                style="background:var(--bg-glass);border:1px solid var(--border);"
                aria-label="Open menu">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"
                    style="color:var(--text-mid);">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" />
                </svg>
            </button>

            {{-- App logo + name --}}
            <div class="flex items-center gap-2">
                <div class="w-7 h-7 rounded-lg flex items-center justify-center"
                    style="background:linear-gradient(135deg,var(--accent),#8b5cf6);">
                    <svg width="14" height="14" viewBox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg">

                        <!-- F -->
                        <path d="M8 14V42" stroke="white" stroke-width="4.5" stroke-linecap="round" />
                        <path d="M8 14H24" stroke="white" stroke-width="4.5" stroke-linecap="round" />
                        <path d="M8 28H20" stroke="white" stroke-width="4.5" stroke-linecap="round" />

                        <!-- T (moved right for spacing) -->
                        <path d="M34 14H50" stroke="white" stroke-width="4.5" stroke-linecap="round" />
                        <path d="M42 14V42" stroke="white" stroke-width="4.5" stroke-linecap="round" />

                    </svg>
                </div>
                <span class="font-display font-bold text-base" style="color:var(--text-hi);letter-spacing:-.02em;">FitTrack-Pro</span>
            </div>

            {{-- Right actions --}}
            <div class="flex items-center gap-2">
                {{-- Notification bell --}}
                <button class="relative w-9 h-9 rounded-xl flex items-center justify-center"
                    style="background:var(--bg-glass);border:1px solid var(--border);"
                    aria-label="Notifications">
                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"
                        style="color:var(--text-mid);width:18px;height:18px;">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                    </svg>
                    {{-- Badge dot --}}
                    <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full"
                        style="background:var(--accent-2);"></span>
                </button>

                {{-- Search --}}
                <button class="w-9 h-9 rounded-xl flex items-center justify-center"
                    style="background:var(--bg-glass);border:1px solid var(--border);"
                    aria-label="Search">
                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"
                        style="color:var(--text-mid);width:18px;height:18px;">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- ════════════════════════════════════════
         MAIN CONTENT SLOT
    ════════════════════════════════════════ --}}
        <main id="app-content">
            {{ $slot }}
        </main>

        {{-- ════════════════════════════════════════
         BOTTOM NAVIGATION  (hidden on splash/auth)
    ════════════════════════════════════════ --}}
        <nav id="app-bottomnav">
            <div class="flex justify-around items-center h-16">

                @php
                $navItems = [
                ['id'=>'home', 'label'=>'Home', 'path'=>'M2.25 12l8.954-8.955a1.126 1.126 0 011.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75'],
                ['id'=>'tasks', 'label'=>'Tasks', 'path'=>'M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z'],
                ['id'=>'analytics', 'label'=>'Stats', 'path'=>'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z'],
                ['id'=>'goals', 'label'=>'Goals', 'path'=>'M15.59 14.37a6 6 0 01-5.84 7.38v-4.8m5.84-2.58a14.98 14.98 0 006.16-12.12A14.98 14.98 0 009.631 8.41m5.96 5.96a14.926 14.926 0 01-5.841 2.58m-.119-8.54a6 6 0 00-7.381 5.84h4.8m2.581-5.84a14.927 14.927 0 00-2.58 5.84m2.699 2.7c-.103.021-.207.041-.311.06a15.09 15.09 0 01-2.448-2.448 14.9 14.9 0 01.06-.312m-2.24 2.39a4.493 4.493 0 00-1.757 4.306 4.493 4.493 0 004.306-1.758M16.5 9a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z'],
                ['id'=>'profile', 'label'=>'Profile', 'path'=>'M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z'],
                ];
                @endphp

                @foreach($navItems as $item)
                <button
                    @click="activeTab = '{{ $item['id'] }}'"
                    class="flex flex-col items-center justify-center flex-1 h-full select-none"
                    :style="activeTab === '{{ $item['id'] }}' ? 'color:var(--accent)' : 'color:var(--text-lo)'"
                    aria-label="{{ $item['label'] }}">
                    <svg class="w-6 h-6 transition-all duration-200"
                        :style="activeTab === '{{ $item['id'] }}' ? 'transform:scale(1.15)' : 'transform:scale(1)'"
                        fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['path'] }}" />
                    </svg>
                    <span class="text-xs mt-0.5 transition-all duration-200"
                        :style="activeTab === '{{ $item['id'] }}' ? 'opacity:1;font-weight:600' : 'opacity:0.5'">
                        {{ $item['label'] }}
                    </span>
                    {{-- Active indicator pip --}}
                    <div class="nav-pip transition-all duration-300"
                        :style="activeTab === '{{ $item['id'] }}' ? 'opacity:1;transform:scale(1)' : 'opacity:0;transform:scale(0)'">
                    </div>
                </button>
                @endforeach

            </div>
        </nav>

        {{-- ════════════════════════════════════════
         SIDEBAR OVERLAY + PANEL
    ════════════════════════════════════════ --}}
        <template x-if="sidebarOpen">
            <div>
                {{-- Dim overlay --}}
                <div id="sidebar-overlay"
                    @click="sidebarOpen = false"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0">
                </div>

                {{-- Sidebar panel --}}
                <div id="sidebar-panel" class="sidebar-open">

                    {{-- ── Sidebar header ── --}}
                    <div class="flex items-center justify-between px-5 py-4"
                        style="border-bottom:1px solid var(--border);">
                        <div class="flex items-center gap-3">
                            {{-- User avatar --}}
                            <div class="w-10 h-10 rounded-2xl flex items-center justify-center font-display font-bold text-base text-white"
                                style="background:linear-gradient(135deg,var(--accent),#8b5cf6);box-shadow:0 4px 16px var(--accent-glow);">
                                @auth {{ strtoupper(substr(auth()->user()->name,0,1)) }} @else M @endauth
                            </div>
                            <div>
                                <p class="font-display font-semibold text-sm" style="color:var(--text-hi);">
                                    @auth {{ auth()->user()->name }} @else Guest @endauth
                                </p>
                                <p class="text-xs" style="color:var(--text-lo);">
                                    @auth {{ auth()->user()->email }} @else Not signed in @endauth
                                </p>
                            </div>
                        </div>
                        {{-- Close X --}}
                        <button @click="sidebarOpen = false"
                            class="w-8 h-8 rounded-xl flex items-center justify-center"
                            style="background:var(--bg-glass);border:1px solid var(--border);">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"
                                style="color:var(--text-mid);">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    {{-- ── Nav links ── --}}
                    <div class="flex-1 py-4">

                        <p class="text-xs font-semibold tracking-widest uppercase px-5 mb-2"
                            style="color:var(--text-lo);">Main</p>

                        @php
                        $sidebarNav = [
                        ['id'=>'home', 'label'=>'Dashboard', 'badge'=>null,
                        'icon'=>'M2.25 12l8.954-8.955a1.126 1.126 0 011.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75'],
                        ['id'=>'tasks', 'label'=>'My Tasks', 'badge'=>'3',
                        'icon'=>'M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z'],
                        ['id'=>'analytics', 'label'=>'Analytics', 'badge'=>null,
                        'icon'=>'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z'],
                        ['id'=>'goals', 'label'=>'Goals', 'badge'=>null,
                        'icon'=>'M15.59 14.37a6 6 0 01-5.84 7.38v-4.8m5.84-2.58a14.98 14.98 0 006.16-12.12A14.98 14.98 0 009.631 8.41m5.96 5.96a14.926 14.926 0 01-5.841 2.58m-.119-8.54a6 6 0 00-7.381 5.84h4.8m2.581-5.84a14.927 14.927 0 00-2.58 5.84m2.699 2.7c-.103.021-.207.041-.311.06a15.09 15.09 0 01-2.448-2.448 14.9 14.9 0 01.06-.312m-2.24 2.39a4.493 4.493 0 00-1.757 4.306 4.493 4.493 0 004.306-1.758M16.5 9a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z'],
                        ];
                        @endphp

                        @foreach($sidebarNav as $nav)
                        <div class="sidebar-item"
                            :class="activeTab === '{{ $nav['id'] }}' ? 'active' : ''"
                            @click="activeTab = '{{ $nav['id'] }}'; sidebarOpen = false">
                            <svg class="sidebar-icon" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $nav['icon'] }}" />
                            </svg>
                            <span class="sidebar-label flex-1">{{ $nav['label'] }}</span>
                            @if($nav['badge'])
                            <span class="badge">{{ $nav['badge'] }}</span>
                            @endif
                        </div>
                        @endforeach

                        <div class="my-4 mx-5" style="border-top:1px solid var(--border);"></div>
                        <p class="text-xs font-semibold tracking-widest uppercase px-5 mb-2"
                            style="color:var(--text-lo);">Account</p>

                        @php
                        $accountNav = [
                        ['id'=>'profile', 'label'=>'Profile', 'badge'=>null,
                        'icon'=>'M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z'],
                        ['id'=>'settings', 'label'=>'Settings', 'badge'=>null,
                        'icon'=>'M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z M15 12a3 3 0 11-6 0 3 3 0 016 0z'],
                        ['id'=>'notifications', 'label'=>'Notifications', 'badge'=>'2',
                        'icon'=>'M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0'],
                        ];
                        @endphp

                        @foreach($accountNav as $nav)
                        <div class="sidebar-item"
                            :class="activeTab === '{{ $nav['id'] }}' ? 'active' : ''"
                            @click="activeTab = '{{ $nav['id'] }}'; sidebarOpen = false">
                            <svg class="sidebar-icon" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $nav['icon'] }}" />
                            </svg>
                            <span class="sidebar-label flex-1">{{ $nav['label'] }}</span>
                            @if($nav['badge'])
                            <span class="badge">{{ $nav['badge'] }}</span>
                            @endif
                        </div>
                        @endforeach
                    </div>

                    {{-- ── Sidebar footer: logout ── --}}
                    <div class="p-4" style="border-top:1px solid var(--border);">
                        @auth
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="sidebar-item w-full"
                                style="margin:0;border-radius:14px;background:rgba(255,101,132,0.08);border:1px solid rgba(255,101,132,0.2);">
                                <svg class="sidebar-icon" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24"
                                    style="color:#ff6584;">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                                </svg>
                                <span class="sidebar-label" style="color:#ff6584;font-weight:500;">Sign Out</span>
                            </button>
                        </form>
                        @endauth

                        <p class="text-center text-xs mt-3" style="color:var(--text-lo);">
                            Mova v1.0.0
                        </p>
                    </div>

                </div>
            </div>
        </template>

    </div>{{-- #app --}}

    @livewireScripts

    <script>
        function appShell() {
            return {
                sidebarOpen: false,
                activeTab: 'home',
            }
        }

        // Remove screen-enter class after animation finishes
        document.addEventListener('animationend', (e) => {
            if (e.target.classList?.contains('screen-enter')) {
                e.target.classList.remove('screen-enter');
            }
        });
    </script>
</body>

</html>