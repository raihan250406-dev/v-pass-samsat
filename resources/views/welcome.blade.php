<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>V-PASS — Pajak Lunas, Jajan Bebas!</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.3/dist/confetti.browser.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@700;800&display=swap" rel="stylesheet">
    <style>
        html {
            scroll-behavior: smooth;
            -webkit-text-size-adjust: 100%;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F4F7FB;
            background-image:
                radial-gradient(at 10% 6%, rgba(37, 99, 235, 0.08) 0px, transparent 48%),
                radial-gradient(at 90% 14%, rgba(250, 204, 21, 0.12) 0px, transparent 46%),
                radial-gradient(#CBD5E1 1px, transparent 1px);
            background-size: 100% 100%, 100% 100%, 26px 26px;
            overflow-x: clip;
        }

        .font-display { font-family: 'Space Grotesk', sans-serif; }

        .gpu {
            will-change: transform, opacity;
            backface-visibility: hidden;
            transform: translateZ(0);
        }

        /* ==================== 1. FLOATING SQUIRCLE LIQUID GLASS NAVBAR ==================== */
        .liquid-glass-nav {
            background: linear-gradient(
                135deg,
                rgba(255, 255, 255, 0.85) 0%,
                rgba(248, 250, 252, 0.72) 55%,
                rgba(255, 255, 255, 0.82) 100%
            );
            backdrop-filter: blur(20px) saturate(185%);
            -webkit-backdrop-filter: blur(20px) saturate(185%);
            border: 1px solid rgba(255, 255, 255, 0.94);
            box-shadow:
                0 18px 40px -12px rgba(11, 30, 91, 0.14),
                0 4px 14px -2px rgba(15, 23, 42, 0.05),
                inset 0 1.5px 1px rgba(255, 255, 255, 0.98),
                inset 0 -1px 1px rgba(148, 163, 184, 0.22);
        }

        /* Smooth Dropdown / Popover Menu Berkarakter */
        .portal-dropdown-panel {
            opacity: 0;
            transform: translateY(-10px) scale(0.97);
            pointer-events: none;
            background-color: rgba(255, 255, 255, 0.97);
            background-image: radial-gradient(rgba(11, 30, 91, 0.08) 1px, transparent 1px);
            background-size: 16px 16px;
            transition:
                opacity 0.22s cubic-bezier(0.16, 1, 0.3, 1),
                transform 0.28s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .portal-dropdown-panel.is-open {
            opacity: 1;
            transform: translateY(0) scale(1);
            pointer-events: auto;
        }

        .portal-dropdown-item {
            opacity: 0;
            transform: translateX(8px);
            transition:
                opacity 0.22s cubic-bezier(0.16, 1, 0.3, 1),
                transform 0.25s cubic-bezier(0.16, 1, 0.3, 1),
                background-color 0.18s ease,
                border-color 0.18s ease,
                box-shadow 0.18s ease;
        }
        .portal-dropdown-panel.is-open .portal-dropdown-item {
            opacity: 1;
            transform: translateX(0);
        }
        .portal-dropdown-panel.is-open .portal-dropdown-item:nth-child(1) { transition-delay: 40ms; }
        .portal-dropdown-panel.is-open .portal-dropdown-item:nth-child(2) { transition-delay: 80ms; }
        .portal-dropdown-panel.is-open .portal-dropdown-item:nth-child(3) { transition-delay: 120ms; }
        .portal-dropdown-panel.is-open .portal-dropdown-item:nth-child(4) { transition-delay: 160ms; }

        /* ==================== 2. FULLSCREEN PULL-TO-TEAR TICKET ANIMATION ==================== */
        #fullscreen-rip-overlay {
            height: 100dvh;
            width: 100%;
        }

        @keyframes logoPopIn {
            0% { opacity: 0; transform: scale(0.85) translate3d(0, 24px, 0); }
            70% { opacity: 1; transform: scale(1.02) translate3d(0, -3px, 0); }
            100% { opacity: 1; transform: scale(1) translate3d(0, 0, 0); }
        }

        @keyframes sheenSweep {
            0% { transform: translateX(-140%) skewX(-22deg); }
            100% { transform: translateX(260%) skewX(-22deg); }
        }

        @keyframes microShake {
            0%, 100% { transform: translate3d(0, 0, 0); }
            20% { transform: translate3d(-5px, 2px, 0); }
            45% { transform: translate3d(5px, -2px, 0); }
            70% { transform: translate3d(-3px, -1px, 0); }
        }

        @keyframes stampSlam {
            0% { opacity: 0; transform: translate(-50%, -50%) scale(2.4) rotate(-18deg); }
            70% { opacity: 1; transform: translate(-50%, -50%) scale(0.92) rotate(-6deg); }
            100% { opacity: 1; transform: translate(-50%, -50%) scale(1) rotate(-8deg); }
        }

        @keyframes pullHint {
            0%, 100% { transform: translateX(0) rotate(0deg); }
            50% { transform: translateX(6px) rotate(1.5deg); }
        }

        @keyframes modalPop {
            0% { opacity: 0; transform: scale(0.95) translateY(12px); }
            100% { opacity: 1; transform: scale(1) translateY(0); }
        }

        @keyframes cardEntrance {
            0% { opacity: 0; transform: translateY(16px) scale(0.985); }
            100% { opacity: 1; transform: translateY(0) scale(1); }
        }

        .animate-hero-pop { animation: logoPopIn 0.65s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        .animate-shake { animation: microShake 0.32s ease-in-out; }
        .animate-pull-hint { animation: pullHint 1.3s ease-in-out infinite; }
        .animate-modal-pop { animation: modalPop 0.25s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        .promo-card-entrance { animation: cardEntrance 0.55s cubic-bezier(0.22, 1, 0.36, 1) both; }

        .sheen-card { position: relative; overflow: hidden; }
        .sheen-card::after {
            content: '';
            position: absolute;
            inset: 0;
            width: 45%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.30), transparent);
            animation: sheenSweep 3.8s cubic-bezier(0.4, 0, 0.2, 1) 0.4s infinite;
            pointer-events: none;
        }

        /* Garis Tegangan Perforasi saat Tiket Ketarik */
        #seam-tension {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 65%;
            width: 5px;
            transform: translateX(-50%);
            z-index: 45;
            pointer-events: none;
            opacity: 0;
            background: linear-gradient(180deg, rgba(250, 204, 21, 0.2), #FFFFFF, #FACC15, rgba(56, 189, 248, 0.3));
            box-shadow: 0 0 22px #FACC15, 0 0 40px rgba(255, 255, 255, 0.9);
            transition: opacity 0.22s ease, transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
        }
        @media (max-width: 767px) { #seam-tension { left: 66%; } }

        #seam-tension.is-taut {
            opacity: 1;
            transform: translateX(-2px) scaleX(1.5);
        }

        #unlock-stamp {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 50;
            pointer-events: none;
            opacity: 0;
            white-space: nowrap;
        }
        #unlock-stamp.slam { animation: stampSlam 0.42s cubic-bezier(0.22, 1, 0.36, 1) forwards; }

        #screen-left {
            transform-origin: bottom left;
            transition: transform 0.42s cubic-bezier(0.25, 1, 0.5, 1);
        }
        #screen-right {
            transform-origin: top left;
            cursor: grab;
            touch-action: pan-y;
            transition: transform 0.42s cubic-bezier(0.25, 1, 0.5, 1), box-shadow 0.35s ease;
        }
        #screen-right:active { cursor: grabbing; }

        #screen-left.is-pulling {
            transform: translate3d(8px, 0, 0) rotate(0.45deg);
        }
        #screen-right.is-pulling {
            transform: translate3d(28px, 12px, 0) rotate(3.8deg) scale(1.015);
            box-shadow: -18px 18px 40px rgba(2, 6, 23, 0.45);
        }

        #screen-left.is-ripped {
            transition: transform 0.32s cubic-bezier(0.22, 1, 0.36, 1);
            transform: translate3d(-16px, -2px, 0) rotate(-1.2deg);
        }
        #screen-right.is-ripped {
            transition: transform 0.32s cubic-bezier(0.22, 1, 0.36, 1);
            transform: translate3d(44px, 24px, 0) rotate(6.8deg);
            box-shadow: -24px 24px 48px rgba(2, 6, 23, 0.5);
        }

        #screen-left.is-open {
            transition: transform 0.85s cubic-bezier(0.22, 1, 0.36, 1);
            transform: translate3d(-120%, -5%, 0) rotate(-7deg) !important;
        }
        #screen-right.is-open {
            transition: transform 0.85s cubic-bezier(0.32, 1.15, 0.55, 1);
            transform: translate3d(135%, 24%, 0) rotate(18deg) !important;
        }

        .rip-teeth { opacity: 0; transition: opacity 0.12s ease; }
        .is-ripped .rip-teeth, .is-open .rip-teeth { opacity: 1; }

        /* ==================== MARQUEE TOP & PARTNER MARQUEE ==================== */
        @keyframes marqueeScroll {
            0% { transform: translate3d(0%, 0, 0); }
            100% { transform: translate3d(-50%, 0, 0); }
        }

        .animate-marquee {
            display: flex;
            width: max-content;
            animation: marqueeScroll 24s linear infinite;
        }

        .animate-partner-marquee {
            display: flex;
            width: max-content;
            animation: marqueeScroll 28s linear infinite;
        }
        .partner-track-wrap:hover .animate-partner-marquee,
        .partner-track-wrap:active .animate-partner-marquee {
            animation-play-state: paused;
        }

        /* Coakan Tiket Promo Halus */
        .coupon-divider { position: relative; }
        .coupon-divider::before,
        .coupon-divider::after {
            content: '';
            position: absolute;
            width: 18px;
            height: 18px;
            background-color: #F4F7FB;
            border-radius: 9999px;
            top: -9px;
            border: 1px solid rgba(15, 23, 42, 0.10);
            z-index: 10;
        }
        .coupon-divider::before { left: -25px; }
        .coupon-divider::after { right: -25px; }
        @media (min-width: 640px) {
            .coupon-divider::before { left: -33px; }
            .coupon-divider::after { right: -33px; }
        }
    </style>
</head>
<body class="text-slate-900 min-h-dvh flex flex-col justify-between selection:bg-amber-200 selection:text-blue-950">

    <!-- ==================== 1. FULLSCREEN PULL-TO-TEAR OVERLAY ==================== -->
    <div id="fullscreen-rip-overlay" class="fixed inset-0 z-50 flex overflow-hidden select-none">

        <!-- BELAHAN LAYAR KIRI -->
        <div id="screen-left" class="gpu relative w-[66%] md:w-[65%] h-full bg-[#0B1E5B] text-white flex flex-col justify-between p-4 sm:p-8 md:p-12 border-r-4 border-dashed border-yellow-300/85 min-w-0">
            <div class="absolute inset-0 opacity-15 bg-[linear-gradient(to_right,#ffffff_1px,transparent_1px),linear-gradient(to_bottom,#ffffff_1px,transparent_1px)] bg-[size:28px_28px] sm:bg-[size:36px_36px] pointer-events-none"></div>
            <div class="absolute -top-28 -left-28 w-72 sm:w-96 h-72 sm:h-96 bg-blue-500/30 rounded-full blur-3xl pointer-events-none"></div>

            <!-- Gigi Sobekan Kiri -->
            <svg class="rip-teeth absolute top-0 -right-[12px] sm:-right-[14px] h-full w-[14px] sm:w-[16px] text-[#0B1E5B] z-30" preserveAspectRatio="none" viewBox="0 0 10 100">
                <polygon fill="currentColor" points="0,0 10,2.5 0,5 10,7.5 0,10 10,12.5 0,15 10,17.5 0,20 10,22.5 0,25 10,27.5 0,30 10,32.5 0,35 10,37.5 0,40 10,42.5 0,45 10,47.5 0,50 10,52.5 0,55 10,57.5 0,60 10,62.5 0,65 10,67.5 0,70 10,72.5 0,75 10,77.5 0,80 10,82.5 0,85 10,87.5 0,90 10,92.5 0,95 10,97.5 0,100" />
            </svg>

            <div class="relative z-10 flex items-center justify-between gap-2">
                <span class="inline-flex items-center gap-1.5 bg-white/10 border border-white/20 text-yellow-300 font-display text-[10px] sm:text-xs font-extrabold tracking-wider sm:tracking-widest uppercase px-2.5 sm:px-3.5 py-1 sm:py-1.5 rounded-xl truncate">
                    🎟️ OFFICIAL DIGITAL PASS
                </span>
                <span class="hidden md:inline-block font-mono text-xs font-bold text-blue-300 shrink-0">
                    UPPD SAMSAT KAB. PEMALANG
                </span>
            </div>

            <div class="relative z-10 my-auto flex flex-col items-start py-2">
                <div class="animate-hero-pop sheen-card bg-white rounded-2xl sm:rounded-3xl border border-white/80 shadow-[0_20px_45px_rgba(2,6,23,0.45),0_0_0_3px_rgba(250,204,21,0.85)] px-4 py-3.5 sm:px-8 sm:py-6 md:px-10 md:py-8 mb-4 sm:mb-6">
                    <img src="{{ asset('images/logo-vpass.png') }}" alt="Logo V-PASS" class="h-14 sm:h-24 md:h-36 w-auto object-contain">
                </div>

                <h2 class="font-display text-xl sm:text-3xl md:text-5xl font-extrabold text-white tracking-tight leading-tight">
                    Pajak Lunas, <span class="text-yellow-300">Jajan Bebas!</span>
                </h2>
                <p class="text-[11px] sm:text-sm md:text-base text-blue-200 font-medium mt-1.5 sm:mt-2 max-w-md leading-relaxed">
                    Tarik potongan tiket di kanan untuk menyobek & membuka promo diskon mitra Pemalang!
                </p>
            </div>

            <div class="relative z-10 pt-3 sm:pt-4 border-t border-white/15 flex items-center justify-between gap-2 text-[10px] sm:text-xs font-bold text-blue-200">
                <span class="truncate">SISTEM VOUCHER PAJAK SAMSAT</span>
                <span class="font-mono text-yellow-300 shrink-0">#VPASS-2026</span>
            </div>
        </div>

        <!-- BELAHAN LAYAR KANAN (STUB YANG KETARIK LALU SOBEK) -->
        <div id="screen-right" title="Klik atau tarik ke kanan untuk sobek tiket!" class="gpu relative w-[34%] md:w-[35%] h-full bg-gradient-to-b from-amber-300 via-yellow-400 to-amber-400 text-slate-950 flex flex-col justify-between items-center p-3 sm:p-8 md:p-10 text-center min-w-0">
            <!-- Gigi Sobekan Kanan -->
            <svg class="rip-teeth absolute top-0 -left-[12px] sm:-left-[14px] h-full w-[14px] sm:w-[16px] text-yellow-400 z-30" preserveAspectRatio="none" viewBox="0 0 10 100">
                <polygon fill="currentColor" points="10,0 0,2.5 10,5 0,7.5 10,10 0,12.5 10,15 0,17.5 10,20 0,22.5 10,25 0,27.5 10,30 0,32.5 10,35 0,37.5 10,40 0,42.5 10,45 0,47.5 10,50 0,52.5 10,55 0,57.5 10,60 0,62.5 10,65 0,67.5 10,70 0,72.5 10,75 0,77.5 10,80 0,82.5 10,85 0,87.5 10,90 0,92.5 10,95 0,97.5 10,100" />
            </svg>

            <span class="font-display text-[9px] sm:text-xs font-extrabold uppercase tracking-wider sm:tracking-widest bg-white/95 text-slate-950 px-2.5 sm:px-3.5 py-1 sm:py-1.5 rounded-xl border border-slate-900/15 shadow-md">
                ADMIT ONE
            </span>

            <div class="my-auto flex flex-col items-center">
                <span class="font-display text-xl sm:text-4xl md:text-5xl font-extrabold tracking-tight text-slate-950 leading-none">
                    V-PASS
                </span>
                <span id="stub-badge" class="animate-pull-hint mt-2.5 sm:mt-3 inline-flex items-center gap-1 font-display text-[9px] sm:text-xs font-extrabold uppercase tracking-wider bg-slate-950 text-yellow-300 px-2.5 sm:px-3.5 py-1.5 rounded-lg shadow-md transition-colors duration-200">
                    <span>SOBEK</span>
                    <span>&rarr;</span>
                </span>
            </div>

            <div class="w-full max-w-[140px] sm:max-w-[180px] space-y-1 sm:space-y-1.5">
                <div class="h-5 sm:h-8 w-full bg-[repeating-linear-gradient(90deg,#020617,#020617_2px,transparent_2px,transparent_5px)] sm:bg-[repeating-linear-gradient(90deg,#020617,#020617_3px,transparent_3px,transparent_7px)] opacity-90"></div>
                <span class="block font-mono text-[9px] sm:text-xs font-extrabold tracking-widest text-slate-950">
                    SAMSAT-PML
                </span>
            </div>
        </div>

        <!-- KILAU GARIS TEGANGAN SAAT KETARIK -->
        <div id="seam-tension"></div>

        <!-- STEMPEL BESAR SAAT SOBEKAN SELESAI -->
        <div id="unlock-stamp" class="bg-emerald-400 text-slate-950 font-display text-lg sm:text-3xl md:text-4xl font-extrabold uppercase tracking-wider px-4 sm:px-6 py-2 sm:py-3 rounded-2xl border-2 border-slate-950 shadow-2xl">
            PROMO UNLOCKED ✓
        </div>
    </div>

    <!-- ==================== 2. HALAMAN UTAMA ==================== -->
    <div id="main-portal" class="min-h-dvh flex flex-col justify-between">

        <!-- Top Running Marquee Strip -->
        <div class="bg-gradient-to-r from-[#081542] via-[#0B1E5B] to-[#081542] text-amber-300 border-b border-white/10 py-2 overflow-hidden">
            <div class="animate-marquee gpu font-display text-[10px] sm:text-[11px] font-extrabold tracking-[0.12em] uppercase flex items-center gap-5 sm:gap-6">
                <span>⚡ PAJAK LUNAS, DAPET V-PASS</span>
                <span class="text-white/40">•</span>
                <span>🎟️ CLAIM VOUCHER MAKAN, KOPI & LIFESTYLE PEMALANG</span>
                <span class="text-white/40">•</span>
                <span>🔥 SCAN QR DI KASIR MERCHANT PARTNER</span>
                <span class="text-white/40">•</span>
                <span>⚡ PAJAK LUNAS, JAJAN BEBAS!</span>
                <span class="text-white/40">•</span>
                <span>🎟️ UPPD SAMSAT KABUPATEN PEMALANG</span>
                <span class="text-white/40">•</span>
                <span>⚡ PAJAK LUNAS, DAPET V-PASS</span>
                <span class="text-white/40">•</span>
                <span>🎟️ CLAIM VOUCHER MAKAN, KOPI & LIFESTYLE PEMALANG</span>
                <span class="text-white/40">•</span>
                <span>🔥 SCAN QR DI KASIR MERCHANT PARTNER</span>
                <span class="text-white/40">•</span>
                <span>⚡ PAJAK LUNAS, JAJAN BEBAS!</span>
                <span class="text-white/40">•</span>
                <span>🎟️ UPPD SAMSAT KABUPATEN PEMALANG</span>
            </div>
        </div>

        <!-- FLOATING LIQUID GLASS NAVBAR + SMOOTH FLOATING DROPDOWN MENU -->
        <div class="sticky top-0 z-30 pt-2.5 sm:pt-4 px-3 sm:px-6 pointer-events-none">
            <div class="max-w-6xl mx-auto relative" id="portal-menu-wrapper">
                <header class="pointer-events-auto liquid-glass-nav rounded-2xl px-3.5 sm:px-6 py-2.5 sm:py-3 flex items-center justify-between gap-3 relative overflow-hidden transition-all duration-300">
                    <div class="absolute inset-x-10 top-0 h-[1.5px] bg-gradient-to-r from-transparent via-white to-transparent opacity-95 pointer-events-none"></div>

                    <a href="{{ route('home') }}" class="flex items-center gap-2.5 sm:gap-3.5 relative z-10 group shrink-0">
                        <img src="{{ asset('images/logo-vpass.png') }}" alt="V-PASS" class="h-8 sm:h-10 w-auto object-contain drop-shadow-sm group-hover:scale-[1.03] transition-transform duration-300">
                        <div class="hidden sm:block border-l border-slate-900/15 pl-3.5">
                            <span class="block font-display text-[11px] font-extrabold text-[#0B1E5B] uppercase tracking-[0.14em]">Digital Reward Pass</span>
                            <span class="block text-[11px] text-slate-500 font-medium">UPPD Samsat Kab. Pemalang</span>
                        </div>
                    </a>

                    <div class="relative z-10 shrink-0">
                        <button type="button" id="portal-menu-btn" onclick="togglePortalDropdown(event)" aria-expanded="false"
                            class="inline-flex items-center gap-2 bg-gradient-to-b from-[#132E85] to-[#0B1E5B] hover:from-[#18389E] hover:to-[#0E256E] text-amber-300 hover:text-white font-display text-xs font-extrabold uppercase tracking-wider px-4 sm:px-5 py-2.5 rounded-xl border border-blue-400/30 shadow-[0_8px_20px_-4px_rgba(11,30,91,0.42),inset_0_1px_0_rgba(255,255,255,0.28)] hover:-translate-y-0.5 transition-all duration-200 cursor-pointer shrink-0">
                            <span>Akses Portal</span>
                            <span id="portal-menu-arrow" class="transition-transform duration-200 inline-block">▾</span>
                        </button>
                    </div>
                </header>

                <!-- Smooth Floating Dropdown Panel (Berkarakter V-PASS, Tanpa Popup) -->
                <div id="portal-dropdown"
                    class="portal-dropdown-panel pointer-events-auto absolute right-0 mt-2.5 w-80 sm:w-[340px] rounded-2xl border border-slate-200/90 shadow-[0_24px_54px_-12px_rgba(11,30,91,0.28)] overflow-hidden z-40">

                    <!-- Accent Header Strip -->
                    <div class="bg-gradient-to-r from-[#0B1E5B] via-[#132E85] to-[#081542] px-4 py-3 flex items-center justify-between border-b border-amber-300/30">
                        <div class="flex items-center gap-2">
                            <span class="bg-amber-300 text-slate-950 font-display text-[9px] font-extrabold uppercase tracking-widest px-2 py-0.5 rounded-md">
                                V-PASS
                            </span>
                            <span class="font-display text-[10px] font-extrabold uppercase tracking-[0.14em] text-blue-100">
                                Pilih Jalur Masuk
                            </span>
                        </div>
                        <span class="inline-flex items-center gap-1 text-[10px] font-mono font-bold text-emerald-300">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                            LIVE
                        </span>
                    </div>

                    <div class="p-2.5 space-y-1.5">
                        <!-- 1. GABUNG MITRA -->
                        <button type="button" onclick="closePortalDropdown(); openPartnerModal();"
                            class="portal-dropdown-item group w-full flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl text-left bg-emerald-50/75 hover:bg-emerald-100/90 border border-emerald-200/70 hover:border-emerald-300 shadow-2xs cursor-pointer">
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="w-8 h-8 rounded-lg bg-emerald-500 text-white font-display text-xs font-extrabold flex items-center justify-center shrink-0 shadow-xs">
                                    +
                                </span>
                                <div class="min-w-0">
                                    <span class="block font-display text-xs font-extrabold uppercase tracking-wider text-emerald-950">
                                        Gabung Mitra
                                    </span>
                                    <span class="block text-[11px] text-emerald-800/80 font-medium truncate">
                                        Daftarkan usaha & promo UMKM
                                    </span>
                                </div>
                            </div>
                            <span class="text-emerald-700 font-bold group-hover:translate-x-1 transition-transform shrink-0">&rarr;</span>
                        </button>

                        <!-- 2. ADMIN -->
                        <a href="{{ route('login.user') }}?role=admin"
                            class="portal-dropdown-item group w-full flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl bg-slate-50/90 hover:bg-[#0B1E5B] border border-slate-200/80 hover:border-[#0B1E5B] shadow-2xs">
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="w-8 h-8 rounded-lg bg-[#0B1E5B] group-hover:bg-amber-300 text-amber-300 group-hover:text-slate-950 font-display text-[11px] font-extrabold flex items-center justify-center shrink-0 transition-colors">
                                    ADM
                                </span>
                                <div class="min-w-0">
                                    <span class="block font-display text-xs font-extrabold uppercase tracking-wider text-[#0B1E5B] group-hover:text-white transition-colors">
                                        Admin
                                    </span>
                                    <span class="block text-[11px] text-slate-500 group-hover:text-blue-200 font-medium truncate transition-colors">
                                        Kelola voucher & verifikasi mitra
                                    </span>
                                </div>
                            </div>
                            <span class="text-[#0B1E5B] group-hover:text-amber-300 font-bold group-hover:translate-x-1 transition-all shrink-0">&rarr;</span>
                        </a>

                        <!-- 3. MERCHANT -->
                        <a href="{{ route('login.user') }}?role=merchant"
                            class="portal-dropdown-item group w-full flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl bg-amber-50/80 hover:bg-amber-300 border border-amber-200/80 hover:border-amber-400 shadow-2xs">
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="w-8 h-8 rounded-lg bg-amber-400 group-hover:bg-slate-950 text-slate-950 group-hover:text-amber-300 font-display text-[11px] font-extrabold flex items-center justify-center shrink-0 transition-colors">
                                    MRC
                                </span>
                                <div class="min-w-0">
                                    <span class="block font-display text-xs font-extrabold uppercase tracking-wider text-amber-950">
                                        Merchant
                                    </span>
                                    <span class="block text-[11px] text-amber-900/75 font-medium truncate">
                                        Redeem kode & rekap kasir outlet
                                    </span>
                                </div>
                            </div>
                            <span class="text-amber-800 font-bold group-hover:translate-x-1 transition-transform shrink-0">&rarr;</span>
                        </a>

                        <!-- 4. WAJIB PAJAK -->
                        <a href="{{ route('login.taxpayer') }}"
                            class="portal-dropdown-item group w-full flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl bg-blue-50/75 hover:bg-blue-600 border border-blue-200/75 hover:border-blue-600 shadow-2xs">
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="w-8 h-8 rounded-lg bg-blue-600 group-hover:bg-white text-white group-hover:text-blue-700 font-display text-[11px] font-extrabold flex items-center justify-center shrink-0 transition-colors">
                                    WP
                                </span>
                                <div class="min-w-0">
                                    <span class="block font-display text-xs font-extrabold uppercase tracking-wider text-blue-950 group-hover:text-white transition-colors">
                                        Wajib Pajak
                                    </span>
                                    <span class="block text-[11px] text-blue-800/75 group-hover:text-blue-100 font-medium truncate transition-colors">
                                        Cek plat & klaim voucher diskon
                                    </span>
                                </div>
                            </div>
                            <span class="text-blue-700 group-hover:text-white font-bold group-hover:translate-x-1 transition-all shrink-0">&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- KONTEN UTAMA -->
        <main class="flex-grow px-3.5 sm:px-6 py-6 sm:py-10 space-y-10 sm:space-y-12">

            <!-- ==================== 1. MITRA YANG BEKERJA SAMA ==================== -->
            <section class="max-w-6xl mx-auto w-full">
                <div class="mb-3.5 sm:mb-4">
                    <div class="inline-flex items-center gap-2 bg-blue-50 border border-blue-200/80 text-[#0B1E5B] font-display text-[10px] font-extrabold uppercase tracking-[0.14em] px-3 py-1 rounded-lg mb-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                        <span>Official Partner Pemalang</span>
                    </div>
                    <h2 class="font-display text-xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                        Mitra UMKM yang Bekerja Sama
                    </h2>
                </div>

                @php
                    $partnerList = (isset($merchants) && $merchants->count() > 0)
                        ? $merchants
                        : collect([
                            (object)['merchant_name' => 'KOPSU JADOEL', 'category' => 'Kopi & Kedai'],
                            (object)['merchant_name' => 'KOPI PEMALANG', 'category' => 'Coffee Shop'],
                            (object)['merchant_name' => 'UPPD SAMSAT PEMALANG', 'category' => 'Layanan Publik'],
                            (object)['merchant_name' => 'MITRA KULINER PEMALANG', 'category' => 'F&B Partner'],
                        ]);
                @endphp

                <div class="partner-track-wrap bg-white/85 backdrop-blur-md rounded-2xl border border-slate-200/90 shadow-[0_12px_32px_-12px_rgba(15,23,42,0.08)] py-3.5 sm:py-4 overflow-hidden relative">
                    <div class="pointer-events-none absolute inset-y-0 left-0 w-8 sm:w-20 bg-gradient-to-r from-white to-transparent z-10"></div>
                    <div class="pointer-events-none absolute inset-y-0 right-0 w-8 sm:w-20 bg-gradient-to-l from-white to-transparent z-10"></div>

                    <div class="animate-partner-marquee gpu flex items-center gap-3 sm:gap-4 px-3 sm:px-4">
                        @for ($loopSet = 0; $loopSet < 3; $loopSet++)
                            @foreach ($partnerList as $m)
                                @php
                                    $mName = $m->merchant_name ?? 'Mitra V-PASS';
                                    $initials = collect(explode(' ', $mName))
                                        ->filter()
                                        ->take(2)
                                        ->map(fn($w) => strtoupper(substr($w, 0, 1)))
                                        ->implode('');
                                    $logoPath = $m->logo ?? $m->logo_path ?? null;
                                @endphp
                                <div class="flex items-center gap-3 bg-slate-50/90 hover:bg-white border border-slate-200/90 shadow-sm rounded-xl px-3.5 sm:px-4 py-2 sm:py-2.5 shrink-0 transition-all duration-200">
                                    @if (!empty($logoPath))
                                        <img src="{{ asset('storage/' . $logoPath) }}" alt="{{ $mName }}" class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl object-cover border border-slate-200 bg-white shrink-0">
                                    @else
                                        <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-gradient-to-br from-[#0B1E5B] to-[#1E3A8A] text-amber-300 flex items-center justify-center font-display text-xs font-extrabold tracking-wider shrink-0 shadow-inner">
                                            {{ $initials ?: 'VP' }}
                                        </div>
                                    @endif

                                    <div class="pr-1 sm:pr-2">
                                        <span class="block font-display text-xs sm:text-sm font-extrabold text-slate-900 uppercase tracking-tight leading-tight">
                                            {{ $mName }}
                                        </span>
                                        <span class="inline-flex items-center gap-1.5 text-[10px] sm:text-[11px] font-semibold text-emerald-700 mt-0.5">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            {{ $m->category ?? 'Verified Partner V-PASS' }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        @endfor
                    </div>
                </div>
            </section>

            <!-- ==================== 2. DISKON SPESIAL WAJIB PAJAK ==================== -->
            <section id="katalog-promo" class="max-w-6xl mx-auto w-full">

                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-6 sm:mb-7">
                    <div class="min-w-0">
                        <div class="inline-flex items-center gap-2 bg-amber-100/90 border border-amber-300/80 text-amber-950 font-display text-[10px] font-extrabold uppercase tracking-[0.14em] px-3 py-1 rounded-lg mb-2 sm:mb-2.5">
                            <span class="relative flex h-2 w-2">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-500 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-amber-600"></span>
                            </span>
                            <span>{{ isset($availableVouchers) ? $availableVouchers->count() : 0 }} Diskon Aktif Hari Ini</span>
                        </div>
                        <h1 class="font-display text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight leading-snug">
                            Diskon Spesial
                            <span class="bg-gradient-to-r from-[#0B1E5B] to-[#1D4ED8] text-amber-300 px-3 py-0.5 sm:px-3.5 sm:py-1 rounded-xl shadow-[0_6px_16px_-4px_rgba(11,30,91,0.35)] inline-block mt-1 sm:mt-0 sm:ml-1">
                                Wajib Pajak
                            </span>
                        </h1>
                    </div>

                    <div class="flex items-center gap-2.5 w-full md:w-auto relative shrink-0">
                        <input type="text" id="promo-search" onkeyup="filterPromos()" placeholder="Cari diskon / merchant..."
                            class="w-full md:w-72 bg-white/95 text-slate-900 placeholder-slate-400 text-base sm:text-sm font-medium pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 focus:border-[#0B1E5B] focus:ring-4 focus:ring-blue-500/10 shadow-sm focus:outline-none transition-all">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-sm pointer-events-none">🔍</span>
                    </div>
                </div>

                @if (!isset($availableVouchers) || $availableVouchers->count() === 0)
                    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-[0_12px_32px_-12px_rgba(15,23,42,0.08)] p-8 sm:p-12 text-center">
                        <span class="inline-block bg-amber-100 text-amber-900 font-display text-[11px] font-extrabold uppercase tracking-wider px-3 py-1 rounded-lg mb-2">
                            Stay Tuned
                        </span>
                        <h3 class="font-display text-lg sm:text-xl font-extrabold text-slate-900">
                            Belum Ada Diskon Aktif Saat Ini
                        </h3>
                    </div>
                @else
                    <div id="promo-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-7">
                        @foreach ($availableVouchers as $index => $voucher)
                            @php
                                $merchantName = $voucher->merchant->merchant_name ?? 'Mitra Samsat';
                            @endphp

                            <a href="{{ route('login.taxpayer') }}"
                               style="animation-delay: {{ ($index % 6) * 80 }}ms;"
                               class="promo-item promo-card-entrance group bg-white rounded-3xl border border-slate-200/90 shadow-[0_14px_34px_-12px_rgba(11,30,91,0.12)] hover:shadow-[0_22px_44px_-12px_rgba(11,30,91,0.20)] hover:-translate-y-1.5 overflow-hidden flex flex-col justify-between transition-all duration-300 min-w-0"
                               data-search="{{ strtolower($merchantName . ' ' . $voucher->title . ' ' . $voucher->discount_label) }}">

                                <div class="sheen-card bg-gradient-to-br from-[#0B1E5B] via-[#132E85] to-[#081542] text-white p-4 sm:p-5 relative overflow-hidden">
                                    <div class="absolute inset-0 opacity-12 bg-[linear-gradient(to_right,#ffffff_1px,transparent_1px),linear-gradient(to_bottom,#ffffff_1px,transparent_1px)] bg-[size:20px_20px]"></div>
                                    <div class="absolute -right-8 -top-8 w-28 h-28 rounded-full bg-amber-300/15 blur-xl pointer-events-none"></div>

                                    <div class="relative z-10 flex items-center justify-between gap-2 mb-3.5 sm:mb-4 min-w-0">
                                        <span class="inline-flex items-center gap-1.5 bg-white/12 backdrop-blur-md text-white font-display text-[10px] font-extrabold uppercase tracking-wider px-2.5 sm:px-3 py-1 rounded-lg border border-white/20 truncate min-w-0">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-300 shrink-0"></span>
                                            <span class="truncate">{{ $merchantName }}</span>
                                        </span>

                                        <span class="inline-flex items-center gap-1.5 text-[10px] font-extrabold text-emerald-200 bg-emerald-400/20 border border-emerald-300/40 px-2.5 py-0.5 rounded-lg shrink-0">
                                            <span class="relative flex h-1.5 w-1.5">
                                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-300 opacity-75"></span>
                                                <span class="relative inline-flex rounded-full h-1.5 w-1.5 bg-emerald-300"></span>
                                            </span>
                                            AKTIF
                                        </span>
                                    </div>

                                    <div class="relative z-10 bg-gradient-to-r from-amber-300 via-yellow-300 to-amber-200 text-slate-950 rounded-2xl px-3.5 sm:px-4 py-3 shadow-[0_8px_20px_rgba(0,0,0,0.22)] border border-white/60 flex items-center justify-between gap-2 min-w-0">
                                        <div class="min-w-0">
                                            <span class="block font-display text-[9px] font-extrabold uppercase tracking-[0.16em] text-blue-950/75">
                                                Penawaran Eksklusif
                                            </span>
                                            <span class="block font-display text-xl sm:text-[26px] font-extrabold uppercase tracking-tight leading-tight truncate">
                                                {{ $voucher->discount_label }}
                                            </span>
                                        </div>
                                        <span class="text-xl sm:text-2xl group-hover:scale-110 transition-transform duration-300 shrink-0">
                                            🎟️
                                        </span>
                                    </div>
                                </div>

                                <div class="p-5 sm:p-6 flex flex-col justify-between gap-4 bg-white">
                                    <div class="min-w-0">
                                        <span class="block text-[10px] font-display font-extrabold uppercase tracking-[0.14em] text-slate-400 mb-1">
                                            Program Promo
                                        </span>
                                        <h3 class="font-display text-base sm:text-lg font-extrabold text-slate-900 uppercase tracking-tight leading-snug line-clamp-1 group-hover:text-[#0B1E5B] transition-colors">
                                            {{ $voucher->title }}
                                        </h3>
                                    </div>

                                    <div class="coupon-divider border-t border-dashed border-slate-200"></div>

                                    <div class="w-full inline-flex items-center justify-between bg-gradient-to-b from-[#132E85] to-[#0B1E5B] group-hover:from-[#193BB0] group-hover:to-[#0F2773] text-amber-300 group-hover:text-white font-display text-xs font-extrabold uppercase tracking-wider px-4 py-3 rounded-xl shadow-[0_8px_20px_-6px_rgba(11,30,91,0.42)] transition-all">
                                        <span>Klaim Diskon Ini</span>
                                        <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>

                    <div id="promo-empty-search" class="hidden bg-white rounded-3xl border border-slate-200 p-8 text-center mt-6">
                        <p class="font-display text-sm font-extrabold text-slate-800">
                            Diskon yang kamu cari nggak ketemu 🔍
                        </p>
                    </div>
                @endif
            </section>

        </main>

        <!-- Footer -->
        <footer class="py-5 sm:py-6 px-4 sm:px-6 bg-white/85 backdrop-blur-md border-t border-slate-200/80 text-center text-xs font-medium text-slate-500 mt-8 sm:mt-10">
            &copy; {{ date('Y') }} <span class="font-display font-extrabold text-[#0B1E5B]">V-PASS</span> — Voucher Pajak Apresiasi Samsat • UPPD Kabupaten Pemalang.
        </footer>
    </div>

    <!-- ==================== 3. MODAL POPUP FORM PENGAJUAN MITRA ==================== -->
    <div id="partner-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-3 sm:p-4 bg-slate-950/65 backdrop-blur-sm overflow-y-auto">
        <div class="animate-modal-pop relative w-full max-w-2xl bg-white rounded-3xl border border-slate-200 shadow-[0_24px_60px_-15px_rgba(11,30,91,0.38)] overflow-hidden my-auto">

            <!-- Header Modal -->
            <div class="bg-gradient-to-r from-[#0B1E5B] to-[#132E85] text-white px-5 sm:px-6 py-4 sm:py-5 flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <span class="inline-block font-display text-[10px] font-extrabold uppercase tracking-[0.15em] text-amber-300 mb-0.5">
                        Open Partnership Pemalang
                    </span>
                    <h3 class="font-display text-lg sm:text-2xl font-extrabold tracking-tight truncate">
                        Form Pengajuan Gabung Mitra V-PASS
                    </h3>
                </div>
                <button type="button" onclick="closePartnerModal()" class="w-9 h-9 rounded-xl bg-white/12 hover:bg-red-500 text-white flex items-center justify-center font-bold text-base transition-colors cursor-pointer shrink-0">
                    ✕
                </button>
            </div>

            <!-- Body Form Modal -->
            <div class="p-4 sm:p-8 max-h-[82dvh] overflow-y-auto">
                <p class="text-xs sm:text-sm text-slate-600 font-medium mb-5">
                    Daftarkan kedai kopi, kuliner, atau usahamu untuk berkolaborasi dengan <strong>UPPD Samsat Kabupaten Pemalang</strong>. Tim kami akan segera menghubungimu untuk aktivasi akun kasir!
                </p>

                @if ($errors->any())
                    <div class="mb-5 bg-red-50 border border-red-300 text-red-800 rounded-2xl p-4 text-xs font-semibold">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form id="partner-apply-form" action="{{ route('partner.apply') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-display text-xs font-extrabold uppercase tracking-wider text-slate-700 mb-1.5">
                                Nama Usaha / Brand *
                            </label>
                            <input type="text" name="merchant_name" value="{{ old('merchant_name') }}" required placeholder="Contoh: KOPSU JADOEL"
                                class="w-full bg-slate-50 focus:bg-white text-slate-900 text-base sm:text-sm font-semibold px-4 py-3 rounded-xl border border-slate-300 focus:border-[#0B1E5B] focus:ring-4 focus:ring-blue-500/10 focus:outline-none transition-all">
                        </div>

                        <!-- CUSTOM COMBOBOX KATEGORI USAHA -->
                        <div class="relative" id="category-combobox">
                            <label class="block font-display text-xs font-extrabold uppercase tracking-wider text-slate-700 mb-1.5">
                                Kategori Usaha *
                            </label>
                            <div class="relative">
                                <input
                                    type="text"
                                    id="category-input"
                                    name="category"
                                    value="{{ old('category') }}"
                                    required
                                    autocomplete="off"
                                    placeholder="Ketik atau pilih kategori..."
                                    onfocus="openCategoryDropdown()"
                                    oninput="filterCategoryOptions()"
                                    class="w-full bg-slate-50 focus:bg-white text-slate-900 text-base sm:text-sm font-semibold pl-4 pr-10 py-3 rounded-xl border border-slate-300 focus:border-[#0B1E5B] focus:ring-4 focus:ring-blue-500/10 focus:outline-none transition-all"
                                >
                                <button
                                    type="button"
                                    onclick="toggleCategoryDropdown()"
                                    title="Lihat daftar kategori"
                                    class="absolute inset-y-0 right-2 my-auto w-7 h-7 rounded-lg bg-amber-300 hover:bg-amber-400 text-slate-950 flex items-center justify-center text-xs font-extrabold transition-transform cursor-pointer"
                                    id="category-chevron"
                                >
                                    ▾
                                </button>
                            </div>

                            <div
                                id="category-dropdown"
                                class="hidden absolute left-0 right-0 mt-2 bg-white rounded-2xl border border-slate-200 shadow-[0_16px_36px_-8px_rgba(11,30,91,0.22)] z-40 overflow-hidden"
                            >
                                <div class="bg-slate-50 px-3.5 py-2 border-b border-slate-100 flex items-center justify-between">
                                    <span class="font-display text-[10px] font-extrabold uppercase tracking-wider text-slate-500">
                                        Pilih atau ketik bebas di atas
                                    </span>
                                    <span class="text-[10px] font-bold text-[#0B1E5B]">Custom</span>
                                </div>
                                <div id="category-options" class="max-h-48 overflow-y-auto divide-y divide-slate-100">
                                    <button type="button" onclick="selectCategory('Kopi & Kedai')" class="cat-opt w-full text-left px-3.5 py-2.5 text-xs font-semibold text-slate-800 hover:bg-amber-50 flex items-center gap-2.5 transition-colors cursor-pointer">
                                        <span>☕</span><span>Kopi & Kedai</span>
                                    </button>
                                    <button type="button" onclick="selectCategory('Kuliner & Resto')" class="cat-opt w-full text-left px-3.5 py-2.5 text-xs font-semibold text-slate-800 hover:bg-amber-50 flex items-center gap-2.5 transition-colors cursor-pointer">
                                        <span>🍜</span><span>Kuliner & Resto</span>
                                    </button>
                                    <button type="button" onclick="selectCategory('Otomotif & Cuci Kendaraan')" class="cat-opt w-full text-left px-3.5 py-2.5 text-xs font-semibold text-slate-800 hover:bg-amber-50 flex items-center gap-2.5 transition-colors cursor-pointer">
                                        <span>🏍️</span><span>Otomotif & Cuci Kendaraan</span>
                                    </button>
                                    <button type="button" onclick="selectCategory('Barbershop & Grooming')" class="cat-opt w-full text-left px-3.5 py-2.5 text-xs font-semibold text-slate-800 hover:bg-amber-50 flex items-center gap-2.5 transition-colors cursor-pointer">
                                        <span>💈</span><span>Barbershop & Grooming</span>
                                    </button>
                                    <button type="button" onclick="selectCategory('Fashion & Lifestyle')" class="cat-opt w-full text-left px-3.5 py-2.5 text-xs font-semibold text-slate-800 hover:bg-amber-50 flex items-center gap-2.5 transition-colors cursor-pointer">
                                        <span>👟</span><span>Fashion & Lifestyle</span>
                                    </button>
                                    <button type="button" onclick="selectCategory('Jasa & Lainnya')" class="cat-opt w-full text-left px-3.5 py-2.5 text-xs font-semibold text-slate-800 hover:bg-amber-50 flex items-center gap-2.5 transition-colors cursor-pointer">
                                        <span>🛠️</span><span>Jasa & Lainnya</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-display text-xs font-extrabold uppercase tracking-wider text-slate-700 mb-1.5">
                                Nama Pemilik / PIC *
                            </label>
                            <input type="text" name="pic_name" value="{{ old('pic_name') }}" required placeholder="Nama lengkap penanggung jawab"
                                class="w-full bg-slate-50 focus:bg-white text-slate-900 text-base sm:text-sm font-semibold px-4 py-3 rounded-xl border border-slate-300 focus:border-[#0B1E5B] focus:ring-4 focus:ring-blue-500/10 focus:outline-none transition-all">
                        </div>

                        <div>
                            <label class="block font-display text-xs font-extrabold uppercase tracking-wider text-slate-700 mb-1.5">
                                Nomor WhatsApp Aktif *
                            </label>
                            <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="Contoh: 081234567890"
                                class="w-full bg-slate-50 focus:bg-white text-slate-900 text-base sm:text-sm font-semibold px-4 py-3 rounded-xl border border-slate-300 focus:border-[#0B1E5B] focus:ring-4 focus:ring-blue-500/10 focus:outline-none transition-all">
                        </div>
                    </div>

                    <!-- INPUT UPLOAD FOTO LOGO (PNG, MAKS. 10 MB) -->
                    <div>
                        <label for="partner-logo-input" class="block font-display text-xs font-extrabold uppercase tracking-wider text-slate-700 mb-1.5">
                            Foto Logo Usaha (Format PNG, Maks. 10 MB) *
                        </label>
                        <div class="bg-slate-50 border-2 border-dashed border-slate-300 hover:border-[#0B1E5B] rounded-2xl p-3.5 transition-colors">
                            <input
                                type="file"
                                id="partner-logo-input"
                                name="logo"
                                accept=".png,image/png"
                                required
                                onchange="handleLogoChange(this)"
                                class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:font-display file:text-xs file:font-extrabold file:uppercase file:tracking-wider file:bg-[#0B1E5B] file:text-amber-300 hover:file:bg-[#132E85] file:cursor-pointer cursor-pointer"
                            >
                            <div class="mt-2 flex flex-wrap items-center justify-between gap-2 text-[11px] text-slate-500 font-medium">
                                <span>Hanya file <strong class="text-slate-800">.PNG</strong> • Maksimal <strong class="text-slate-800">10 MB</strong></span>
                                <span id="partner-logo-info" class="font-mono font-bold text-[#0B1E5B] truncate">Belum ada file dipilih</span>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block font-display text-xs font-extrabold uppercase tracking-wider text-slate-700 mb-1.5">
                            Alamat Lengkap Lokasi Usaha *
                        </label>
                        <input type="text" name="address" value="{{ old('address') }}" required placeholder="Jl. Pemuda / Area Kab. Pemalang..."
                            class="w-full bg-slate-50 focus:bg-white text-slate-900 text-base sm:text-sm font-semibold px-4 py-3 rounded-xl border border-slate-300 focus:border-[#0B1E5B] focus:ring-4 focus:ring-blue-500/10 focus:outline-none transition-all">
                    </div>

                    <div>
                        <label class="block font-display text-xs font-extrabold uppercase tracking-wider text-slate-700 mb-1.5">
                            Rencana Promo / Diskon yang Ditawarkan *
                        </label>
                        <textarea name="promo_plan" rows="2" required placeholder="Contoh: Diskon 20% semua varian es kopi susu untuk Wajib Pajak Pemalang"
                            class="w-full bg-slate-50 focus:bg-white text-slate-900 text-base sm:text-sm font-semibold px-4 py-3 rounded-xl border border-slate-300 focus:border-[#0B1E5B] focus:ring-4 focus:ring-blue-500/10 focus:outline-none transition-all">{{ old('promo_plan') }}</textarea>
                    </div>

                    <div class="pt-2 flex flex-col sm:flex-row items-center gap-3">
                        <button type="button" onclick="closePartnerModal()"
                            class="w-full sm:w-auto px-5 py-3.5 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-700 font-display text-xs font-extrabold uppercase tracking-wider cursor-pointer transition-colors">
                            Batal
                        </button>
                        <button type="submit"
                            class="w-full flex-1 inline-flex items-center justify-center gap-2 bg-gradient-to-b from-[#132E85] to-[#0B1E5B] hover:from-[#193BB0] hover:to-[#0F2773] text-amber-300 hover:text-white font-display text-xs sm:text-sm font-extrabold uppercase tracking-wider py-3.5 px-6 rounded-xl shadow-[0_10px_24px_-6px_rgba(11,30,91,0.45)] transition-all cursor-pointer">
                            <span>Kirim Pengajuan Mitra</span>
                            <span>&rarr;</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const partnerModal = document.getElementById('partner-modal');
        const categoryInput = document.getElementById('category-input');
        const categoryDropdown = document.getElementById('category-dropdown');
        const categoryChevron = document.getElementById('category-chevron');
        const categoryCombobox = document.getElementById('category-combobox');
        const portalDropdown = document.getElementById('portal-dropdown');
        const portalMenuBtn = document.getElementById('portal-menu-btn');
        const portalMenuArrow = document.getElementById('portal-menu-arrow');
        const portalMenuWrapper = document.getElementById('portal-menu-wrapper');
        const MAX_LOGO_BYTES = 10 * 1024 * 1024; // 10 MB

        function openPortalDropdown() {
            if (!portalDropdown) return;
            portalDropdown.classList.add('is-open');
            if (portalMenuBtn) portalMenuBtn.setAttribute('aria-expanded', 'true');
            if (portalMenuArrow) portalMenuArrow.style.transform = 'rotate(180deg)';
        }

        function closePortalDropdown() {
            if (!portalDropdown) return;
            portalDropdown.classList.remove('is-open');
            if (portalMenuBtn) portalMenuBtn.setAttribute('aria-expanded', 'false');
            if (portalMenuArrow) portalMenuArrow.style.transform = 'rotate(0deg)';
        }

        function togglePortalDropdown(e) {
            if (e) e.stopPropagation();
            if (!portalDropdown) return;
            if (portalDropdown.classList.contains('is-open')) {
                closePortalDropdown();
            } else {
                openPortalDropdown();
            }
        }

        function handleLogoChange(input) {
            const infoEl = document.getElementById('partner-logo-info');
            const file = input.files && input.files[0];

            if (!file) {
                if (infoEl) infoEl.textContent = 'Belum ada file dipilih';
                return;
            }

            const isPng = file.type === 'image/png' || file.name.toLowerCase().endsWith('.png');
            const sizeMb = (file.size / (1024 * 1024)).toFixed(2);

            if (!isPng) {
                input.value = '';
                if (infoEl) infoEl.textContent = 'Format harus PNG';
                Swal.fire({
                    icon: 'error',
                    title: 'Format File Tidak Sesuai',
                    text: 'Foto logo wajib menggunakan format PNG (.png).',
                    confirmButtonColor: '#0B1E5B'
                });
                return;
            }

            if (file.size > MAX_LOGO_BYTES) {
                input.value = '';
                if (infoEl) infoEl.textContent = `Ukuran ${sizeMb} MB (Melebihi 10 MB)`;
                Swal.fire({
                    icon: 'error',
                    title: 'Ukuran File Terlalu Besar',
                    text: `Ukuran logo ${sizeMb} MB melebihi batas maksimal 10 MB.`,
                    confirmButtonColor: '#0B1E5B'
                });
                return;
            }

            if (infoEl) {
                infoEl.textContent = `${file.name} (${sizeMb} MB) ✓`;
            }
        }

        const partnerForm = document.getElementById('partner-apply-form');
        if (partnerForm) {
            partnerForm.addEventListener('submit', function (e) {
                const logoInput = document.getElementById('partner-logo-input');
                const file = logoInput && logoInput.files ? logoInput.files[0] : null;

                if (!file) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'warning',
                        title: 'Logo Belum Dipilih',
                        text: 'Silakan pilih foto logo usaha berformat PNG (maksimal 10 MB).',
                        confirmButtonColor: '#0B1E5B'
                    });
                    return;
                }

                const isPng = file.type === 'image/png' || file.name.toLowerCase().endsWith('.png');
                if (!isPng) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'error',
                        title: 'Format File Tidak Sesuai',
                        text: 'Foto logo wajib berformat PNG (.png).',
                        confirmButtonColor: '#0B1E5B'
                    });
                    return;
                }

                if (file.size > MAX_LOGO_BYTES) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'error',
                        title: 'Ukuran File Terlalu Besar',
                        text: 'Ukuran foto logo maksimal 10 MB.',
                        confirmButtonColor: '#0B1E5B'
                    });
                }
            });
        }

        function openPartnerModal() {
            closePortalDropdown();
            partnerModal.classList.remove('hidden');
            partnerModal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function closePartnerModal() {
            partnerModal.classList.add('hidden');
            partnerModal.classList.remove('flex');
            document.body.style.overflow = '';
            closeCategoryDropdown();
        }

        function openCategoryDropdown() {
            categoryDropdown.classList.remove('hidden');
            categoryChevron.style.transform = 'rotate(180deg)';
            filterCategoryOptions();
        }

        function closeCategoryDropdown() {
            categoryDropdown.classList.add('hidden');
            categoryChevron.style.transform = 'rotate(0deg)';
        }

        function toggleCategoryDropdown() {
            if (categoryDropdown.classList.contains('hidden')) {
                openCategoryDropdown();
                categoryInput.focus();
            } else {
                closeCategoryDropdown();
            }
        }

        function selectCategory(value) {
            categoryInput.value = value;
            closeCategoryDropdown();
        }

        function filterCategoryOptions() {
            const keyword = categoryInput.value.toLowerCase().trim();
            const options = document.querySelectorAll('.cat-opt');
            let matchCount = 0;

            options.forEach(opt => {
                const label = opt.innerText.toLowerCase();
                if (!keyword || label.includes(keyword)) {
                    opt.classList.remove('hidden');
                    matchCount++;
                } else {
                    opt.classList.add('hidden');
                }
            });

            if (matchCount === 0) {
                closeCategoryDropdown();
            } else {
                categoryDropdown.classList.remove('hidden');
            }
        }

        document.addEventListener('click', function (e) {
            if (portalMenuWrapper && !portalMenuWrapper.contains(e.target)) {
                closePortalDropdown();
            }
            if (categoryCombobox && !categoryCombobox.contains(e.target)) {
                closeCategoryDropdown();
            }
        });

        partnerModal.addEventListener('click', function (e) {
            if (e.target === partnerModal) {
                closePartnerModal();
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closePortalDropdown();
                if (!partnerModal.classList.contains('hidden')) {
                    closePartnerModal();
                }
            }
        });

        document.addEventListener("DOMContentLoaded", function () {
            const overlay = document.getElementById('fullscreen-rip-overlay');
            const screenLeft = document.getElementById('screen-left');
            const screenRight = document.getElementById('screen-right');
            const seamTension = document.getElementById('seam-tension');
            const stubBadge = document.getElementById('stub-badge');
            const unlockStamp = document.getElementById('unlock-stamp');

            let hasTriggered = false;

            function executePullAndTear() {
                if (hasTriggered) return;
                hasTriggered = true;

                stubBadge.classList.remove('animate-pull-hint');
                stubBadge.innerHTML = '<span>MENARIK...</span>';
                screenLeft.classList.add('is-pulling');
                screenRight.classList.add('is-pulling');
                seamTension.classList.add('is-taut');

                setTimeout(() => {
                    overlay.classList.add('animate-shake');
                    seamTension.style.opacity = '0';

                    screenLeft.classList.remove('border-dashed', 'is-pulling');
                    screenRight.classList.remove('is-pulling');
                    screenLeft.classList.add('is-ripped');
                    screenRight.classList.add('is-ripped');

                    stubBadge.innerText = 'SOBEK ✓';
                    stubBadge.classList.replace('bg-slate-950', 'bg-emerald-600');
                    stubBadge.classList.replace('text-yellow-300', 'text-white');

                    unlockStamp.classList.add('slam');

                    if (typeof confetti === 'function') {
                        confetti({
                            particleCount: 75,
                            spread: 85,
                            origin: { x: 0.64, y: 0.5 },
                            colors: ['#FACC15', '#1D4ED8', '#FFFFFF', '#10B981']
                        });
                    }
                }, 420);

                setTimeout(() => {
                    unlockStamp.style.opacity = '0';
                    unlockStamp.style.transition = 'opacity 0.25s ease';

                    overlay.classList.add('pointer-events-none');
                    screenLeft.classList.add('is-open');
                    screenRight.classList.add('is-open');

                    setTimeout(() => {
                        overlay.style.display = 'none';
                    }, 880);
                }, 880);
            }

            @if (session('partner_success') || $errors->any())
                overlay.style.display = 'none';
            @else
                screenRight.addEventListener('click', executePullAndTear);
                screenRight.addEventListener('touchstart', executePullAndTear, { passive: true });
                screenLeft.addEventListener('click', executePullAndTear);
                setTimeout(executePullAndTear, 1050);
            @endif

            @if ($errors->any())
                openPartnerModal();
            @endif

            @if (session('partner_success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Pengajuan Terkirim!',
                    text: @json(session('partner_success')),
                    confirmButtonColor: '#0B1E5B',
                    confirmButtonText: 'Mantap, Siap!'
                });
            @endif
        });

        function filterPromos() {
            const query = document.getElementById('promo-search').value.toLowerCase().trim();
            const items = document.querySelectorAll('.promo-item');
            const emptyBox = document.getElementById('promo-empty-search');
            let visibleCount = 0;

            items.forEach(item => {
                const text = item.getAttribute('data-search') || '';
                if (text.includes(query)) {
                    item.classList.remove('hidden');
                    visibleCount++;
                } else {
                    item.classList.add('hidden');
                }
            });

            if (emptyBox) {
                if (visibleCount === 0 && items.length > 0) {
                    emptyBox.classList.remove('hidden');
                } else {
                    emptyBox.classList.add('hidden');
                }
            }
        }
    </script>
</body>
</html>