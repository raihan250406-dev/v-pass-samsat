<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Login Mitra & Admin — V-PASS Samsat</title>
    <script src="https://cdn.tailwindcss.com"></script>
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
                radial-gradient(at 8% 5%, rgba(37, 99, 235, 0.08) 0px, transparent 48%),
                radial-gradient(at 92% 12%, rgba(250, 204, 21, 0.11) 0px, transparent 45%),
                radial-gradient(#CBD5E1 1px, transparent 1px);
            background-size: 100% 100%, 100% 100%, 26px 26px;
            overflow-x: clip;
        }

        .font-display {
            font-family: 'Space Grotesk', sans-serif;
        }

        .gpu-smooth {
            will-change: transform, opacity;
            backface-visibility: hidden;
            transform: translateZ(0);
        }

        /* Floating Squircle Liquid Glass Bar */
        .liquid-glass-bar {
            background: linear-gradient(
                135deg,
                rgba(255, 255, 255, 0.82) 0%,
                rgba(248, 250, 252, 0.65) 55%,
                rgba(255, 255, 255, 0.78) 100%
            );
            backdrop-filter: blur(20px) saturate(185%);
            -webkit-backdrop-filter: blur(20px) saturate(185%);
            border: 1px solid rgba(255, 255, 255, 0.92);
            box-shadow:
                0 18px 40px -12px rgba(11, 30, 91, 0.14),
                0 4px 14px -2px rgba(15, 23, 42, 0.05),
                inset 0 1.5px 1px rgba(255, 255, 255, 0.98),
                inset 0 -1px 1px rgba(148, 163, 184, 0.22);
        }

        @keyframes slideUpFade {
            0% {
                opacity: 0;
                transform: translate3d(0, 22px, 0) scale(0.985);
            }
            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }

        @keyframes logoShimmer {
            0% { transform: translateX(-140%) skewX(-22deg); }
            100% { transform: translateX(260%) skewX(-22deg); }
        }

        @keyframes gentleHover {
            0%, 100% { transform: translate3d(0, 0px, 0); }
            50% { transform: translate3d(0, -5px, 0); }
        }

        @keyframes stampPop {
            0% {
                opacity: 0;
                transform: scale(1.6) rotate(-6deg);
            }
            70% {
                opacity: 1;
                transform: scale(0.95) rotate(1.5deg);
            }
            100% {
                opacity: 1;
                transform: scale(1) rotate(0deg);
            }
        }

        .animate-stage {
            animation: slideUpFade 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        .animate-float-logo {
            animation: gentleHover 3.6s ease-in-out infinite;
        }

        .logo-shimmer {
            position: relative;
            overflow: hidden;
        }
        .logo-shimmer::after {
            content: '';
            position: absolute;
            inset: 0;
            width: 45%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.55), transparent);
            animation: logoShimmer 3.2s cubic-bezier(0.4, 0, 0.2, 1) infinite;
            pointer-events: none;
        }

        .animate-stamp-in {
            animation: stampPop 0.42s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        /* Coakan Tiket Form Kanan yang Halus */
        .ticket-divider {
            position: relative;
        }
        .ticket-divider::before,
        .ticket-divider::after {
            content: '';
            position: absolute;
            width: 18px;
            height: 18px;
            background-color: #F4F7FB;
            border-radius: 9999px;
            top: -9px;
            border: 1px solid rgba(15, 23, 42, 0.10);
            z-index: 20;
        }
        .ticket-divider::before { left: -28px; }
        .ticket-divider::after { right: -28px; }
        @media (min-width: 640px) {
            .ticket-divider::before { left: -38px; }
            .ticket-divider::after { right: -38px; }
        }
    </style>
</head>
<body class="text-slate-900 min-h-dvh flex flex-col justify-between selection:bg-amber-200 selection:text-blue-950">

    @php
        $isAdmin = request('role') === 'admin';
    @endphp

    <!-- ==================== OVERLAY LOADING -> VERIFIED SAAT SUBMIT KE DASHBOARD ==================== -->
    <div id="verify-overlay" class="fixed inset-0 z-50 bg-[#081542]/92 backdrop-blur-md hidden items-center justify-center p-3.5 sm:p-4 opacity-0 transition-opacity duration-300 overflow-y-auto">
        <!-- Ambient Soft Glow -->
        <div class="absolute w-72 sm:w-96 h-72 sm:h-96 bg-blue-500/25 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 w-full max-w-md bg-white rounded-3xl border border-slate-200/90 shadow-[0_28px_60px_-15px_rgba(2,6,23,0.65),0_0_0_3px_rgba(250,204,21,0.85)] p-5 sm:p-8 text-center my-auto">
            
            <!-- Logo V-PASS -->
            <div class="inline-flex items-center justify-center bg-slate-50 px-4 sm:px-5 py-2.5 sm:py-3 rounded-2xl border border-slate-200 shadow-sm mb-4 sm:mb-5">
                <img src="{{ asset('images/logo-vpass.png') }}" alt="V-PASS" class="h-10 sm:h-12 w-auto object-contain">
            </div>

            <!-- Email / Role yang Diverifikasi -->
            <div class="mb-4 sm:mb-5 min-w-0">
                <span class="block font-display text-[10px] font-extrabold uppercase tracking-[0.15em] text-slate-400 mb-1.5">
                    {{ $isAdmin ? 'Otentikasi Admin Samsat' : 'Otentikasi Kasir & Merchant' }}
                </span>
                <div id="overlay-email" class="inline-block max-w-full truncate bg-gradient-to-r from-[#0B1E5B] to-[#132E85] text-amber-300 font-mono text-xs sm:text-base font-extrabold px-3.5 sm:px-4 py-2 rounded-xl shadow-[0_8px_20px_-6px_rgba(11,30,91,0.45)]">
                    {{ $isAdmin ? 'admin@samsat.id' : 'kopipemalang@gmail.com' }}
                </div>
            </div>

            <!-- Box Status Progress -> Verified -->
            <div class="bg-slate-50 border border-slate-200/90 rounded-2xl p-3.5 sm:p-4 mb-2">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-2.5">
                    <div class="flex items-center gap-2 min-w-0">
                        <span id="overlay-spinner" class="w-4 h-4 border-2 border-[#0B1E5B] border-t-transparent rounded-full animate-spin shrink-0"></span>
                        <span id="overlay-check" class="hidden w-5 h-5 rounded-full bg-emerald-500 text-white font-extrabold text-xs items-center justify-center animate-stamp-in shrink-0">
                            ✓
                        </span>
                        <span id="overlay-status-text" class="font-display text-[11px] sm:text-xs font-extrabold uppercase tracking-wider text-slate-800 truncate">
                            Memeriksa Kredensial...
                        </span>
                    </div>

                    <span id="overlay-percent" class="font-display text-xs font-extrabold text-[#0B1E5B] bg-blue-50 px-2.5 py-0.5 rounded-lg border border-blue-200 shrink-0">
                        0%
                    </span>

                    <span id="overlay-verified-badge" class="hidden animate-stamp-in font-display text-[10px] sm:text-[11px] font-extrabold uppercase tracking-wider bg-emerald-500 text-white px-2.5 sm:px-3 py-0.5 rounded-lg shadow-sm shrink-0">
                        VERIFIED ✓
                    </span>
                </div>

                <!-- Progress Bar -->
                <div class="w-full h-3 bg-white rounded-full p-0.5 border border-slate-200 overflow-hidden shadow-inner">
                    <div id="overlay-bar" class="h-full w-0 bg-gradient-to-r from-[#0B1E5B] via-amber-400 to-emerald-500 rounded-full transition-all duration-100 ease-out"></div>
                </div>
            </div>

            <p id="overlay-subtext" class="text-xs font-medium text-slate-500 mt-3">
                {{ $isAdmin ? 'Menyiapkan Command Center Admin Samsat...' : 'Menyiapkan Portal Kasir & Promo Merchant...' }}
            </p>
        </div>
    </div>

    <!-- Top Strip -->
    <div class="bg-gradient-to-r from-[#081542] via-[#0B1E5B] to-[#081542] text-amber-300 border-b border-white/10 py-2 px-3 sm:px-4 text-center">
        <span class="font-display text-[10px] sm:text-[11px] font-extrabold tracking-[0.12em] sm:tracking-[0.14em] uppercase block truncate">
            ⚡ PAJAK LUNAS, DAPET V-PASS • UPPD SAMSAT KAB. PEMALANG
        </span>
    </div>

    <!-- Main Split Container -->
    <main class="flex-grow flex flex-col justify-center items-center px-3.5 sm:px-6 py-5 sm:py-10 w-full">
        <div class="w-full max-w-5xl animate-stage gpu-smooth">
            
            <!-- FLOATING LIQUID GLASS NAVIGATION BAR -->
            <div class="liquid-glass-bar rounded-2xl px-3 sm:px-5 py-2.5 flex flex-wrap items-center justify-between gap-2.5 sm:gap-3 mb-4 sm:mb-6 relative overflow-hidden">
                <div class="absolute inset-x-10 top-0 h-[1.5px] bg-gradient-to-r from-transparent via-white to-transparent opacity-95 pointer-events-none"></div>

                <a href="{{ route('home') }}"
                    class="inline-flex items-center gap-1.5 sm:gap-2 bg-white/90 hover:bg-amber-300 text-slate-900 font-display text-[11px] sm:text-xs font-extrabold uppercase tracking-wider px-3 sm:px-4 py-2 rounded-xl border border-slate-200/90 shadow-sm hover:-translate-y-0.5 transition-all duration-200">
                    <span>&larr;</span>
                    <span>Kembali ke Beranda</span>
                </a>

                <!-- Switch Cepat Merchant / Admin -->
                <div class="flex items-center gap-1.5 sm:gap-2">
                    <a href="{{ route('login.user') }}?role=merchant"
                        class="inline-flex items-center gap-1.5 font-display text-[11px] sm:text-xs font-extrabold uppercase tracking-wider px-3 sm:px-3.5 py-2 rounded-xl transition-all duration-200 {{ !$isAdmin ? 'bg-gradient-to-b from-amber-300 to-yellow-400 text-slate-950 border border-amber-400/70 shadow-[0_6px_16px_-4px_rgba(245,158,11,0.35)]' : 'bg-white/75 hover:bg-white text-slate-600 border border-slate-200/80' }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ !$isAdmin ? 'bg-slate-950' : 'bg-slate-400' }}"></span>
                        <span>02 / Merchant</span>
                    </a>
                    <a href="{{ route('login.user') }}?role=admin"
                        class="inline-flex items-center gap-1.5 font-display text-[11px] sm:text-xs font-extrabold uppercase tracking-wider px-3 sm:px-3.5 py-2 rounded-xl transition-all duration-200 {{ $isAdmin ? 'bg-gradient-to-b from-[#132E85] to-[#0B1E5B] text-amber-300 border border-blue-400/30 shadow-[0_6px_16px_-4px_rgba(11,30,91,0.42)]' : 'bg-white/75 hover:bg-white text-slate-600 border border-slate-200/80' }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $isAdmin ? 'bg-amber-300' : 'bg-slate-400' }}"></span>
                        <span>03 / Admin</span>
                    </a>
                </div>
            </div>

            <!-- BENTO SPLIT CARD (KIRI LOGO BESAR | KANAN FORM) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 rounded-3xl border border-slate-200/90 shadow-[0_24px_60px_-15px_rgba(11,30,91,0.16)] overflow-hidden bg-white">
                
                <!-- ==================== PANEL KIRI (7 KOLOM): LOGO V-PASS BESAR ==================== -->
                <div class="lg:col-span-7 bg-gradient-to-br from-[#0B1E5B] via-[#102875] to-[#07133B] text-white p-5 sm:p-10 flex flex-col justify-between relative overflow-hidden min-w-0">
                    
                    <!-- Ambient Soft Glow Halus -->
                    <div class="absolute -top-24 -left-24 w-72 h-72 bg-blue-400/20 rounded-full blur-3xl pointer-events-none"></div>
                    <div class="absolute -bottom-24 -right-24 w-72 h-72 bg-amber-300/15 rounded-full blur-3xl pointer-events-none"></div>

                    <!-- Top Tag -->
                    <div class="relative z-10 flex flex-wrap items-center justify-between gap-2">
                        <span class="inline-flex items-center gap-2 bg-white/12 backdrop-blur-md border border-white/20 text-amber-300 font-display text-[10px] sm:text-[11px] font-extrabold tracking-[0.14em] uppercase px-3 sm:px-3.5 py-1.5 rounded-xl">
                            <span class="relative flex h-2 w-2">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-300 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-amber-300"></span>
                            </span>
                            <span>{{ $isAdmin ? 'Samsat Command Center' : 'Merchant & POS Gateway' }}</span>
                        </span>
                        <span class="font-mono text-[11px] sm:text-xs font-bold text-blue-200/80">V-PASS // 2026</span>
                    </div>

                    <!-- Center: LOGO V-PASS BESAR -->
                    <div class="relative z-10 my-7 sm:my-12 flex flex-col items-center text-center">
                        <div class="animate-float-logo gpu-smooth logo-shimmer bg-white rounded-3xl border border-white/80 shadow-[0_22px_48px_rgba(2,6,23,0.45),0_0_0_3px_rgba(250,204,21,0.85)] px-6 py-5 sm:px-11 sm:py-8">
                            <img src="{{ asset('images/logo-vpass.png') }}" alt="Logo V-PASS" class="w-44 sm:w-64 md:w-80 mx-auto object-contain">
                        </div>

                        <div class="mt-5 sm:mt-6 inline-flex items-center gap-2 {{ $isAdmin ? 'bg-white/14 backdrop-blur-md text-amber-300 border border-white/20' : 'bg-gradient-to-r from-amber-300 via-yellow-300 to-amber-300 text-slate-950 shadow-[0_10px_24px_-6px_rgba(250,204,21,0.45)]' }} font-display text-[11px] sm:text-sm font-extrabold uppercase tracking-wider px-3.5 sm:px-4 py-2 rounded-xl">
                            <span>{{ $isAdmin ? '🛡️' : '📷' }}</span>
                            <span>{{ $isAdmin ? 'Kontrol Penuh Sistem V-PASS' : 'Scan QR & Kelola Promo UMKM' }}</span>
                        </div>
                    </div>

                    <!-- Bottom Tagline & Perks -->
                    <div class="relative z-10 pt-4 sm:pt-5 border-t border-white/15 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 sm:gap-3">
                        <p class="text-xs sm:text-sm text-blue-100/90 font-medium leading-relaxed">
                            {{ $isAdmin ? 'Monitoring transaksi live & approval promo UPPD Samsat Pemalang.' : 'Tarik lebih banyak pelanggan taat pajak ke outlet kamu.' }}
                        </p>

                        <div class="flex flex-wrap items-center gap-2 shrink-0">
                            @if ($isAdmin)
                                <span class="bg-white/12 border border-white/15 text-[11px] font-bold px-2.5 py-1 rounded-lg">✅ Approval</span>
                                <span class="bg-white/12 border border-white/15 text-[11px] font-bold px-2.5 py-1 rounded-lg">📊 Live Audit</span>
                            @else
                                <span class="bg-white/12 border border-white/15 text-[11px] font-bold px-2.5 py-1 rounded-lg">📷 QR Scanner</span>
                                <span class="bg-white/12 border border-white/15 text-[11px] font-bold px-2.5 py-1 rounded-lg">📑 Excel</span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- ==================== PANEL KANAN (5 KOLOM): FORM LOGIN ==================== -->
                <div class="lg:col-span-5 p-5 sm:p-9 flex flex-col justify-center bg-white min-w-0">
                    
                    <div class="mb-5 sm:mb-6">
                        <div class="inline-flex items-center gap-2 {{ $isAdmin ? 'bg-blue-50 border border-blue-200/80 text-[#0B1E5B]' : 'bg-amber-100/90 border border-amber-300/80 text-amber-950' }} font-display text-[10px] font-extrabold uppercase tracking-[0.14em] px-3 py-1 rounded-lg mb-2.5 sm:mb-3">
                            <span class="w-1.5 h-1.5 rounded-full {{ $isAdmin ? 'bg-blue-600' : 'bg-amber-500' }}"></span>
                            <span>{{ $isAdmin ? 'Administrator Samsat' : 'Mitra UMKM & Kasir' }}</span>
                        </div>
                        <h1 class="font-display text-xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                            {{ $isAdmin ? 'Login Panel Admin' : 'Login Portal Merchant' }}
                        </h1>
                        <p class="text-xs sm:text-sm text-slate-500 font-medium mt-1">
                            {{ $isAdmin ? 'Masuk menggunakan akun petugas resmi UPPD Samsat.' : 'Masuk ke kasir untuk scan QR voucher & kelola promo.' }}
                        </p>
                    </div>

                    @if ($errors->any())
                        <div class="mb-5 bg-red-50 border border-red-300 shadow-[0_8px_20px_-6px_rgba(239,68,68,0.22)] text-red-900 p-3.5 rounded-2xl text-xs font-bold flex items-center gap-2.5">
                            <span class="bg-red-600 text-white w-5 h-5 rounded-lg flex items-center justify-center shrink-0">!</span>
                            <span class="break-words">{{ $errors->first() }}</span>
                        </div>
                    @endif

                    <form id="user-login-form" action="{{ route('login.user') }}" method="POST" class="space-y-4 sm:space-y-5">
                        @csrf

                        <!-- Input Email -->
                        <div>
                            <label for="email" class="block font-display text-xs font-extrabold uppercase tracking-wider text-slate-700 mb-2">
                                Alamat Email
                            </label>
                            <input 
                                type="email" 
                                name="email" 
                                id="email" 
                                value="{{ old('email') }}"
                                placeholder="{{ $isAdmin ? 'admin@samsat.id' : 'kopipemalang@gmail.com' }}" 
                                required
                                class="w-full px-4 py-3 sm:py-3.5 rounded-xl bg-slate-50/90 border border-slate-300 focus:bg-white focus:border-[#0B1E5B] focus:ring-4 focus:ring-blue-500/10 focus:outline-none text-base font-semibold text-slate-900 placeholder:text-slate-300 transition-all"
                            >
                        </div>

                        <!-- Input Password + Toggle Lihat Sandi -->
                        <div>
                            <label for="password" class="block font-display text-xs font-extrabold uppercase tracking-wider text-slate-700 mb-2">
                                Kata Sandi (Password)
                            </label>
                            <div class="relative">
                                <input 
                                    type="password" 
                                    name="password" 
                                    id="password" 
                                    placeholder="••••••••" 
                                    required
                                    class="w-full px-4 py-3 sm:py-3.5 pr-12 rounded-xl bg-slate-50/90 border border-slate-300 focus:bg-white focus:border-[#0B1E5B] focus:ring-4 focus:ring-blue-500/10 focus:outline-none text-base font-semibold text-slate-900 placeholder:text-slate-300 transition-all"
                                >
                                <button type="button" onclick="togglePassword()" class="absolute right-3 top-1/2 -translate-y-1/2 bg-white hover:bg-amber-100 text-slate-600 border border-slate-200 rounded-lg px-2 py-1 text-xs font-bold transition-colors cursor-pointer" title="Lihat/Sembunyikan Sandi">
                                    <span id="eye-label">👁️</span>
                                </button>
                            </div>
                        </div>

                        <!-- Submit CTA -->
                        <button type="submit"
                            class="w-full {{ $isAdmin ? 'bg-gradient-to-b from-[#132E85] to-[#0B1E5B] hover:from-[#193BB0] hover:to-[#0F2773] text-amber-300 hover:text-white shadow-[0_12px_26px_-6px_rgba(11,30,91,0.45)]' : 'bg-gradient-to-r from-amber-300 via-yellow-300 to-amber-300 hover:from-amber-200 hover:to-yellow-200 text-slate-950 shadow-[0_12px_26px_-6px_rgba(245,158,11,0.42)]' }} font-display text-xs sm:text-base font-extrabold uppercase tracking-wider py-3.5 sm:py-4 px-4 rounded-xl hover:-translate-y-0.5 transition-all duration-200 cursor-pointer">
                            Masuk ke Dashboard &rarr;
                        </button>
                    </form>

                    <!-- Ticket Stub Info Akun Demo Seeder (Klik untuk Auto-Fill) -->
                    <div class="ticket-divider mt-6 sm:mt-7 pt-5 border-t border-dashed border-slate-200 text-center space-y-2">
                        <span class="block font-display text-[10px] font-extrabold uppercase tracking-[0.14em] text-slate-400">
                            Klik Akun Demo untuk Isi Otomatis
                        </span>
                        <div class="flex flex-col gap-2">
                            <button type="button" onclick="fillDemo('kopipemalang@gmail.com', 'merchant123')"
                                class="w-full bg-slate-50 hover:bg-amber-50 border border-slate-200 hover:border-amber-300 text-[11px] font-semibold text-slate-600 px-3 py-2 rounded-xl transition-colors cursor-pointer break-all">
                                Merchant: <strong class="text-slate-900">kopipemalang@gmail.com</strong> • <span class="font-mono text-slate-500">merchant123</span>
                            </button>
                            <button type="button" onclick="fillDemo('admin@samsat.id', 'admin123')"
                                class="w-full bg-slate-50 hover:bg-blue-50 border border-slate-200 hover:border-blue-300 text-[11px] font-semibold text-slate-600 px-3 py-2 rounded-xl transition-colors cursor-pointer break-all">
                                Admin: <strong class="text-[#0B1E5B]">admin@samsat.id</strong> • <span class="font-mono text-slate-500">admin123</span>
                            </button>
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </main>

    <!-- Footer -->
    <footer class="py-5 px-4 sm:px-6 bg-white/85 backdrop-blur-md border-t border-slate-200/80 text-center text-xs font-medium text-slate-500">
        &copy; {{ date('Y') }} <span class="font-display font-extrabold text-[#0B1E5B]">V-PASS</span> — Voucher Pajak Apresiasi Samsat • UPPD Kabupaten Pemalang.
    </footer>

    <!-- Script Toggle Password, Demo Auto-Fill & Animasi Loading -> Verified -->
    <script>
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        const loginForm = document.getElementById('user-login-form');
        const overlay = document.getElementById('verify-overlay');
        const overlayEmail = document.getElementById('overlay-email');
        const overlayBar = document.getElementById('overlay-bar');
        const overlayPercent = document.getElementById('overlay-percent');
        const overlayStatusText = document.getElementById('overlay-status-text');
        const overlaySubtext = document.getElementById('overlay-subtext');
        const overlaySpinner = document.getElementById('overlay-spinner');
        const overlayCheck = document.getElementById('overlay-check');
        const overlayVerifiedBadge = document.getElementById('overlay-verified-badge');

        // Toggle Show / Hide Password
        function togglePassword() {
            const isHidden = passwordInput.type === 'password';
            passwordInput.type = isHidden ? 'text' : 'password';
            document.getElementById('eye-label').innerText = isHidden ? '🙈' : '👁️';
        }

        // Klik Demo Akun Langsung Terisi
        function fillDemo(email, pass) {
            emailInput.value = email;
            passwordInput.value = pass;
            emailInput.classList.add('bg-amber-50/60');
            passwordInput.classList.add('bg-amber-50/60');
        }

        // Animasi Loading -> VERIFIED saat klik Masuk ke Dashboard
        let isSubmitting = false;
        loginForm.addEventListener('submit', function (e) {
            if (isSubmitting) return;
            e.preventDefault();
            isSubmitting = true;

            overlayEmail.innerText = emailInput.value.trim() || 'user@vpass.id';

            overlay.classList.remove('hidden');
            overlay.classList.add('flex');
            requestAnimationFrame(() => {
                overlay.classList.remove('opacity-0');
            });

            let progress = 0;
            const timer = setInterval(() => {
                progress += Math.floor(Math.random() * 18) + 12;
                if (progress >= 100) {
                    progress = 100;
                    clearInterval(timer);

                    overlayBar.style.width = '100%';
                    overlayPercent.innerText = '100%';

                    setTimeout(() => {
                        overlaySpinner.classList.add('hidden');
                        overlayCheck.classList.remove('hidden');
                        overlayCheck.classList.add('inline-flex');

                        overlayPercent.classList.add('hidden');
                        overlayVerifiedBadge.classList.remove('hidden');

                        overlayStatusText.innerText = 'Akses Diterima!';
                        overlayStatusText.classList.replace('text-slate-800', 'text-emerald-700');
                        overlaySubtext.innerText = 'Membuka Dashboard sekarang...';

                        setTimeout(() => {
                            loginForm.submit();
                        }, 550);
                    }, 200);
                } else {
                    overlayBar.style.width = progress + '%';
                    overlayPercent.innerText = progress + '%';
                }
            }, 85);
        });
    </script>
</body>
</html>