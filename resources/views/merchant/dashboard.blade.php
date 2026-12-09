<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Portal Merchant — V-PASS Samsat</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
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

        /* Floating Squircle Liquid Glass Navbar */
        .liquid-glass-nav {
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

        @keyframes fadeSlideUp {
            0% {
                opacity: 0;
                transform: translate3d(0, 18px, 0);
            }
            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0);
            }
        }

        @keyframes sheenSweep {
            0% { transform: translateX(-140%) skewX(-22deg); }
            100% { transform: translateX(260%) skewX(-22deg); }
        }

        .animate-section {
            animation: fadeSlideUp 0.55s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        .sheen-surface {
            position: relative;
            overflow: hidden;
        }
        .sheen-surface::after {
            content: '';
            position: absolute;
            inset: 0;
            width: 45%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.18), transparent);
            animation: sheenSweep 4.5s cubic-bezier(0.4, 0, 0.2, 1) 0.5s infinite;
            pointer-events: none;
        }

        /* Rapikan tampilan internal html5-qrcode */
        #qr-reader {
            border: none !important;
            background: #060E2B;
        }
        #qr-reader video {
            border-radius: 0.75rem;
            object-fit: cover;
        }
    </style>
</head>
<body class="text-slate-900 min-h-dvh flex flex-col justify-between selection:bg-amber-200 selection:text-blue-950">

    <!-- TOP STRIP -->
    <div class="bg-gradient-to-r from-[#081542] via-[#0B1E5B] to-[#081542] text-amber-300 border-b border-white/10 py-2 px-3 sm:px-4 text-center">
        <span class="font-display text-[10px] sm:text-[11px] font-extrabold tracking-[0.12em] sm:tracking-[0.14em] uppercase block truncate">
            ⚡ MERCHANT & POS GATEWAY • UPPD SAMSAT KABUPATEN PEMALANG
        </span>
    </div>

    <!-- FLOATING SQUIRCLE LIQUID GLASS NAVBAR -->
    <div class="sticky top-0 z-30 pt-2.5 sm:pt-4 px-3 sm:px-6 pointer-events-none">
        <header class="pointer-events-auto liquid-glass-nav max-w-6xl mx-auto rounded-2xl px-3 sm:px-6 py-2.5 sm:py-3 flex items-center justify-between gap-2 sm:gap-3 relative overflow-hidden transition-all duration-300">
            <!-- Kilau Specular Kaca Atas -->
            <div class="absolute inset-x-10 top-0 h-[1.5px] bg-gradient-to-r from-transparent via-white to-transparent opacity-95 pointer-events-none"></div>

            <!-- Brand & Nama Outlet -->
            <div class="flex items-center gap-2.5 sm:gap-3.5 relative z-10 min-w-0">
                <img src="{{ asset('images/logo-vpass.png') }}" alt="V-PASS" class="h-8 sm:h-10 w-auto object-contain drop-shadow-sm shrink-0">
                <div class="border-l border-slate-900/15 pl-2.5 sm:pl-3.5 min-w-0">
                    <span class="block font-display text-[9px] sm:text-[11px] font-extrabold text-[#0B1E5B] uppercase tracking-[0.14em]">
                        Portal Merchant
                    </span>
                    <span class="block text-xs sm:text-sm font-extrabold text-slate-900 truncate">
                        {{ $merchant->merchant_name ?? $merchant->name }}
                    </span>
                </div>
            </div>

            <!-- Jam WIB Real-Time, Status Kasir & Logout -->
            <div class="flex items-center gap-1.5 sm:gap-3 relative z-10 shrink-0">
                <span id="wib-live-clock" class="hidden xl:inline-flex items-center gap-1.5 bg-[#0B1E5B] text-amber-300 font-mono text-[11px] font-extrabold px-3.5 py-2 rounded-xl border border-blue-400/30 shadow-sm shrink-0">
                    🕒 {{ now('Asia/Jakarta')->format('d M Y, H:i:s') }} WIB
                </span>

                <span class="hidden md:inline-flex items-center gap-2 bg-emerald-400/20 text-emerald-950 font-display text-[11px] font-extrabold uppercase tracking-wider px-3.5 py-2 rounded-xl border border-emerald-500/35 shadow-[inset_0_1px_0_rgba(255,255,255,0.85)] shrink-0">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-500 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-600"></span>
                    </span>
                    Kasir Aktif
                </span>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="shrink-0">
                    @csrf
                    <button type="button" onclick="confirmLogout()"
                        class="inline-flex items-center gap-1 sm:gap-1.5 bg-gradient-to-b from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white font-display text-[10px] sm:text-xs font-extrabold uppercase tracking-wider px-3 sm:px-4 py-2 sm:py-2.5 rounded-xl border border-red-400/40 shadow-[0_8px_18px_-4px_rgba(239,68,68,0.45),inset_0_1px_0_rgba(255,255,255,0.35)] hover:-translate-y-0.5 transition-all duration-200 cursor-pointer">
                        <span>Keluar</span>
                        <span class="hidden sm:inline">&rarr;</span>
                    </button>
                </form>
            </div>
        </header>
    </div>

    <!-- KONTEN UTAMA -->
    <main class="flex-grow max-w-6xl w-full mx-auto px-3.5 sm:px-6 py-5 sm:py-9 space-y-6 sm:space-y-9">

        <!-- FLASH MESSAGES -->
        @if (session('success'))
            <div class="animate-section bg-emerald-50/95 backdrop-blur-md border border-emerald-300 shadow-[0_12px_28px_-8px_rgba(16,185,129,0.22)] text-emerald-950 p-3.5 sm:p-4 rounded-2xl text-xs sm:text-sm font-bold flex items-center gap-3">
                <span class="bg-emerald-600 text-white w-7 h-7 rounded-xl flex items-center justify-center shrink-0 shadow-sm">✓</span>
                <span class="break-words">{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="animate-section bg-red-50/95 backdrop-blur-md border border-red-300 shadow-[0_12px_28px_-8px_rgba(239,68,68,0.22)] text-red-950 p-3.5 sm:p-4 rounded-2xl text-xs sm:text-sm font-bold flex items-center gap-3">
                <span class="bg-red-600 text-white w-7 h-7 rounded-xl flex items-center justify-center shrink-0 shadow-sm">!</span>
                <span class="break-words">{{ session('error') }}</span>
            </div>
        @endif

        <!-- RINGKASAN METRIK CEPAT (EXECUTIVE GLASS CARDS) -->
        <div class="animate-section grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            <div class="bg-white/90 backdrop-blur-md rounded-2xl border border-slate-200/90 p-3.5 sm:p-4 shadow-[0_10px_28px_-12px_rgba(11,30,91,0.10)] min-w-0">
                <span class="block font-display text-[9px] sm:text-[10px] font-extrabold uppercase tracking-[0.14em] text-slate-400 truncate">
                    Total Program Promo
                </span>
                <span class="block font-display text-xl sm:text-3xl font-extrabold text-[#0B1E5B] mt-1">
                    {{ $vouchers->count() }}
                </span>
            </div>

            <div class="bg-white/90 backdrop-blur-md rounded-2xl border border-slate-200/90 p-3.5 sm:p-4 shadow-[0_10px_28px_-12px_rgba(11,30,91,0.10)] min-w-0">
                <span class="block font-display text-[9px] sm:text-[10px] font-extrabold uppercase tracking-[0.14em] text-slate-400 truncate">
                    Voucher Tayang
                </span>
                <span class="block font-display text-xl sm:text-3xl font-extrabold text-emerald-600 mt-1">
                    {{ $vouchers->where('status', 'approved')->count() }}
                </span>
            </div>

            <div class="bg-white/90 backdrop-blur-md rounded-2xl border border-slate-200/90 p-3.5 sm:p-4 shadow-[0_10px_28px_-12px_rgba(11,30,91,0.10)] min-w-0">
                <span class="block font-display text-[9px] sm:text-[10px] font-extrabold uppercase tracking-[0.14em] text-slate-400 truncate">
                    Total Diklaim WP
                </span>
                <span class="block font-display text-xl sm:text-3xl font-extrabold text-blue-700 mt-1">
                    {{ $claims->count() }}
                </span>
            </div>

            <div class="bg-white/90 backdrop-blur-md rounded-2xl border border-slate-200/90 p-3.5 sm:p-4 shadow-[0_10px_28px_-12px_rgba(11,30,91,0.10)] min-w-0">
                <span class="block font-display text-[9px] sm:text-[10px] font-extrabold uppercase tracking-[0.14em] text-slate-400 truncate">
                    Berhasil Redeem
                </span>
                <span class="block font-display text-xl sm:text-3xl font-extrabold text-amber-600 mt-1">
                    {{ $claims->where('status', 'used')->count() }}
                </span>
            </div>
        </div>

        <!-- GRID ATAS: KASIR VALIDASI (SCAN QR / INPUT KODE) & BUAT VOUCHER BARU -->
        <div class="animate-section grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-7">

            <!-- KOLOM KIRI (5 KOLOM): KASIR SCAN QR & KODE REDEEM -->
            <section class="lg:col-span-5 bg-gradient-to-br from-[#0B1E5B] via-[#102875] to-[#07133B] text-white rounded-3xl p-5 sm:p-7 border border-blue-400/20 shadow-[0_22px_50px_-14px_rgba(11,30,91,0.45)] flex flex-col justify-between relative overflow-hidden min-w-0">
                <div class="absolute -right-16 -top-16 w-52 h-52 rounded-full bg-amber-300/15 blur-3xl pointer-events-none"></div>
                <div class="absolute -left-16 -bottom-16 w-52 h-52 rounded-full bg-sky-400/15 blur-3xl pointer-events-none"></div>

                <div class="relative z-10">
                    <span class="inline-flex items-center gap-1.5 bg-white/12 backdrop-blur-md text-amber-300 font-display text-[10px] font-extrabold uppercase tracking-[0.14em] px-3 py-1 rounded-lg border border-white/20 mb-3">
                        <span>📷</span>
                        <span>Kasir & Validasi Voucher</span>
                    </span>
                    <h2 class="font-display text-xl sm:text-2xl font-extrabold tracking-tight text-white">
                        Scan QR atau Input Kode
                    </h2>
                    <p class="text-xs text-blue-100/90 font-medium mt-1.5 mb-4 sm:mb-5 leading-relaxed">
                        Arahkan kamera ke QR Code Wajib Pajak atau ketik Kode Redeem secara manual jika kamera tidak terbaca.
                    </p>

                    <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl p-3 sm:p-3.5 mb-4 sm:mb-5">
                        <div id="qr-reader" class="w-full rounded-xl overflow-hidden hidden mb-3 ring-2 ring-amber-300/80"></div>
                        <button type="button" id="btn-toggle-scan" onclick="toggleScanner()"
                            class="w-full bg-white hover:bg-amber-300 text-slate-950 font-display text-[11px] sm:text-xs font-extrabold uppercase tracking-wider py-3 sm:py-3.5 px-3 rounded-xl shadow-[0_6px_16px_rgba(2,6,23,0.28)] transition-all duration-200 cursor-pointer">
                            📷 Buka Kamera Scan QR Code
                        </button>
                    </div>

                    <form id="redeem-form" action="{{ route('merchant.redeem') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block font-display text-[10px] font-extrabold uppercase tracking-[0.15em] text-amber-300 mb-2">
                                Kode Redeem Voucher
                            </label>
                            <input 
                                type="text" 
                                name="redeem_code" 
                                id="redeem_code_input"
                                placeholder="VP-XXXXXX" 
                                required
                                class="w-full px-4 py-3 sm:py-3.5 rounded-2xl bg-white text-slate-950 border border-white font-mono text-lg sm:text-xl font-extrabold tracking-widest uppercase placeholder:text-slate-300 focus:ring-4 focus:ring-amber-300/40 focus:outline-none shadow-inner transition-all"
                            >
                        </div>
                        <button type="submit"
                            class="sheen-surface w-full bg-gradient-to-r from-amber-300 via-yellow-300 to-amber-300 hover:from-amber-200 hover:to-yellow-200 text-slate-950 font-display text-xs sm:text-sm font-extrabold uppercase tracking-wider py-3.5 sm:py-4 px-4 rounded-2xl shadow-[0_12px_26px_-6px_rgba(250,204,21,0.45)] hover:-translate-y-0.5 transition-all duration-200 cursor-pointer">
                            Verifikasi & Gunakan Voucher &rarr;
                        </button>
                    </form>
                </div>

                <div class="relative z-10 text-[11px] text-blue-100/90 font-medium mt-5 sm:mt-6 pt-4 border-t border-white/15 flex items-start gap-2.5 leading-relaxed">
                    <span class="shrink-0 mt-0.5">🛡️</span>
                    <span>Sistem otomatis menolak voucher yang sudah terpakai (anti double-claim) atau kedaluwarsa.</span>
                </div>
            </section>

            <!-- KOLOM KANAN (7 KOLOM): FORM BUAT VOUCHER SENDIRI -->
            <section class="lg:col-span-7 bg-white/95 backdrop-blur-md rounded-3xl p-5 sm:p-7 border border-slate-200/90 shadow-[0_16px_40px_-14px_rgba(11,30,91,0.12)] flex flex-col justify-between min-w-0">
                <div>
                    <div class="flex flex-wrap items-start justify-between gap-2.5 mb-5 sm:mb-6">
                        <div class="min-w-0">
                            <div class="inline-flex items-center gap-2 bg-blue-50 border border-blue-200/80 text-[#0B1E5B] font-display text-[10px] font-extrabold uppercase tracking-[0.14em] px-3 py-1 rounded-lg mb-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                                <span>Manajemen Promo</span>
                            </div>
                            <h2 class="font-display text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                                Ajukan Voucher Baru
                            </h2>
                        </div>
                        <span class="inline-flex items-center gap-1.5 bg-amber-100/90 border border-amber-300/80 text-amber-950 font-display text-[10px] font-extrabold uppercase tracking-wider px-3 py-1.5 rounded-xl shrink-0">
                            <span>⏳</span>
                            <span>Butuh Approval Admin</span>
                        </span>
                    </div>

                    <form action="{{ route('merchant.vouchers.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block font-display text-xs font-extrabold uppercase tracking-wider text-slate-700 mb-1.5">
                                    Judul Promo Voucher
                                </label>
                                <input type="text" name="title" placeholder="Misal: Paket Hemat Pajak Lunas" required
                                    class="w-full px-4 py-3 rounded-xl bg-slate-50/90 border border-slate-300 focus:bg-white focus:border-[#0B1E5B] focus:ring-4 focus:ring-blue-500/10 focus:outline-none text-base sm:text-sm font-semibold text-slate-900 transition-all">
                            </div>
                            <div>
                                <label class="block font-display text-xs font-extrabold uppercase tracking-wider text-slate-700 mb-1.5">
                                    Label Diskon / Benefit
                                </label>
                                <input type="text" name="discount_label" placeholder="Misal: Diskon 25% / Gratis Kopi" required
                                    class="w-full px-4 py-3 rounded-xl bg-slate-50/90 border border-slate-300 focus:bg-white focus:border-[#0B1E5B] focus:ring-4 focus:ring-blue-500/10 focus:outline-none text-base sm:text-sm font-semibold text-slate-900 transition-all">
                            </div>
                        </div>

                        <div>
                            <label class="block font-display text-xs font-extrabold uppercase tracking-wider text-slate-700 mb-1.5">
                                Syarat & Deskripsi Singkat
                            </label>
                            <textarea name="description" rows="2" placeholder="Contoh: Berlaku untuk pembelian minimal Rp 30.000 di outlet utama."
                                class="w-full px-4 py-3 rounded-xl bg-slate-50/90 border border-slate-300 focus:bg-white focus:border-[#0B1E5B] focus:ring-4 focus:ring-blue-500/10 focus:outline-none text-base sm:text-sm font-medium text-slate-800 transition-all"></textarea>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 sm:gap-4">
                            <div class="bg-slate-50/80 border border-slate-200/80 rounded-2xl p-3">
                                <label class="block font-display text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5">
                                    Kuota Voucher
                                </label>
                                <input type="number" name="quota" value="50" min="1" required
                                    class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 focus:border-[#0B1E5B] focus:ring-4 focus:ring-blue-500/10 focus:outline-none font-display text-base font-extrabold text-slate-900 transition-all">
                                <span class="block text-[10px] font-semibold text-slate-400 mt-1.5">Total slot tersedia</span>
                            </div>

                            <div class="bg-slate-50/80 border border-slate-200/80 rounded-2xl p-3">
                                <label class="block font-display text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5">
                                    Maks. Klaim (Hari)
                                </label>
                                <input type="number" name="max_claim_days" value="3" min="1" max="30" required
                                    class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 focus:border-[#0B1E5B] focus:ring-4 focus:ring-blue-500/10 focus:outline-none font-display text-base font-extrabold text-slate-900 transition-all">
                                <span class="block text-[10px] font-semibold text-slate-400 mt-1.5">Sejak voucher keluar</span>
                            </div>

                            <div class="bg-slate-50/80 border border-slate-200/80 rounded-2xl p-3">
                                <label class="block font-display text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5">
                                    Maks. Dipakai (Hari)
                                </label>
                                <input type="number" name="max_use_days" value="4" min="1" max="30" required
                                    class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 focus:border-[#0B1E5B] focus:ring-4 focus:ring-blue-500/10 focus:outline-none font-display text-base font-extrabold text-slate-900 transition-all">
                                <span class="block text-[10px] font-semibold text-slate-400 mt-1.5">Setelah WP klaim</span>
                            </div>
                        </div>

                        <button type="submit"
                            class="w-full bg-gradient-to-b from-[#132E85] to-[#0B1E5B] hover:from-[#193BB0] hover:to-[#0F2773] text-amber-300 hover:text-white font-display text-xs sm:text-sm font-extrabold uppercase tracking-wider py-3.5 sm:py-4 px-4 rounded-xl shadow-[0_10px_24px_-6px_rgba(11,30,91,0.42)] hover:-translate-y-0.5 transition-all duration-200 cursor-pointer mt-2">
                            + Kirim Pengajuan Voucher ke Admin &rarr;
                        </button>
                    </form>
                </div>
            </section>
        </div>

        <!-- DAFTAR VOUCHER MILIK MERCHANT -->
        <section class="animate-section bg-white/95 backdrop-blur-md rounded-3xl p-5 sm:p-7 border border-slate-200/90 shadow-[0_16px_40px_-14px_rgba(11,30,91,0.10)] min-w-0">
            <div class="mb-4 sm:mb-5">
                <div class="inline-flex items-center gap-2 bg-amber-100/90 border border-amber-300/80 text-amber-950 font-display text-[10px] font-extrabold uppercase tracking-[0.14em] px-3 py-1 rounded-lg mb-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                    <span>Katalog Outlet Kamu</span>
                </div>
                <h2 class="font-display text-lg sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                    Daftar Voucher Saya & Status Approval Admin
                </h2>
            </div>

            <div class="overflow-x-auto rounded-2xl border border-slate-200/90">
                <table class="w-full min-w-[620px] text-left border-collapse text-xs sm:text-sm">
                    <thead>
                        <tr class="bg-gradient-to-r from-[#0B1E5B] to-[#132E85] text-amber-300 font-display text-[11px] uppercase tracking-wider">
                            <th class="py-3.5 px-4">Nama Voucher</th>
                            <th class="py-3.5 px-4">Benefit</th>
                            <th class="py-3.5 px-4">Kuota Terklaim</th>
                            <th class="py-3.5 px-4">Aturan Waktu</th>
                            <th class="py-3.5 px-4">Status Admin</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/80 bg-white">
                        @forelse ($vouchers as $v)
                            <tr class="hover:bg-slate-50/90 transition-colors">
                                <td class="py-3.5 px-4 font-bold text-slate-900">{{ $v->title }}</td>
                                <td class="py-3.5 px-4">
                                    <span class="inline-block bg-amber-100 text-amber-950 border border-amber-300/80 font-display text-xs font-extrabold px-2.5 py-1 rounded-lg whitespace-nowrap">
                                        {{ $v->discount_label }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 font-display font-extrabold text-[#0B1E5B] whitespace-nowrap">
                                    {{ $v->claimed_count }} / {{ $v->quota }}
                                </td>
                                <td class="py-3.5 px-4 text-xs font-semibold text-slate-500">
                                    Klaim maks {{ $v->max_claim_days }} hr • Pakai maks {{ $v->max_use_days }} hr
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    @if ($v->status === 'approved')
                                        <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-800 border border-emerald-300 font-display text-[11px] font-extrabold uppercase px-3 py-1 rounded-lg">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            <span>Approved (Tayang)</span>
                                        </span>
                                    @elseif ($v->status === 'rejected')
                                        <span class="inline-flex items-center gap-1.5 bg-red-50 text-red-800 border border-red-300 font-display text-[11px] font-extrabold uppercase px-3 py-1 rounded-lg">
                                            <span>✕ Ditolak Admin</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 bg-amber-50 text-amber-900 border border-amber-300 font-display text-[11px] font-extrabold uppercase px-3 py-1 rounded-lg">
                                            <span>⏳ Menunggu Approval</span>
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-slate-400 font-semibold text-xs">
                                    Belum ada voucher yang dibuat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <!-- TABEL DATA WAJIB PAJAK YANG KLAIM & EXPORT EXCEL -->
        <section class="animate-section bg-white/95 backdrop-blur-md rounded-3xl p-5 sm:p-7 border border-slate-200/90 shadow-[0_16px_40px_-14px_rgba(11,30,91,0.10)] min-w-0">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-4 sm:mb-5">
                <div class="min-w-0">
                    <div class="inline-flex items-center gap-2 bg-emerald-50 border border-emerald-200/90 text-emerald-900 font-display text-[10px] font-extrabold uppercase tracking-[0.14em] px-3 py-1 rounded-lg mb-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        <span>Rekap Transaksi Pelanggan • Real-Time WIB</span>
                    </div>
                    <h2 class="font-display text-lg sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                        Data Wajib Pajak Klaim Voucher
                    </h2>
                    <p class="text-xs text-slate-500 font-medium mt-0.5">
                        Daftar Nopol yang telah mengklaim dan menggunakan voucher Anda.
                    </p>
                </div>

                <a href="{{ route('merchant.export') }}"
                    class="inline-flex items-center justify-center gap-2 bg-gradient-to-b from-emerald-500 to-emerald-600 hover:from-emerald-600 hover:to-emerald-700 text-white font-display text-[11px] sm:text-xs font-extrabold uppercase tracking-wider px-4 py-3 rounded-xl border border-emerald-400/40 shadow-[0_8px_20px_-4px_rgba(16,185,129,0.4),inset_0_1px_0_rgba(255,255,255,0.3)] hover:-translate-y-0.5 transition-all shrink-0 w-full sm:w-auto">
                    <span>📊 Download Laporan Excel (.xlsx)</span>
                </a>
            </div>

            <div class="overflow-x-auto rounded-2xl border border-slate-200/90">
                <table class="w-full min-w-[700px] text-left border-collapse text-xs sm:text-sm">
                    <thead>
                        <tr class="bg-slate-900 text-white font-display text-[11px] uppercase tracking-wider">
                            <th class="py-3.5 px-4">No</th>
                            <th class="py-3.5 px-4">Nomor Polisi</th>
                            <th class="py-3.5 px-4">Nama Voucher</th>
                            <th class="py-3.5 px-4">Kode Redeem</th>
                            <th class="py-3.5 px-4">Jam Klaim</th>
                            <th class="py-3.5 px-4">Jam Dipakai</th>
                            <th class="py-3.5 px-4">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/80 bg-white">
                        @forelse ($claims as $index => $c)
                            @php
                                $claimedWib = $c->claimed_at ? \Carbon\Carbon::parse($c->claimed_at)->setTimezone('Asia/Jakarta') : null;
                                $usedWib = $c->used_at ? \Carbon\Carbon::parse($c->used_at)->setTimezone('Asia/Jakarta') : null;
                            @endphp
                            <tr class="hover:bg-slate-50/90 transition-colors">
                                <td class="py-3.5 px-4 font-semibold text-slate-400">{{ $index + 1 }}</td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="font-mono font-extrabold text-xs text-slate-950 bg-amber-200/90 px-2.5 py-1 rounded-lg border border-amber-400/60">
                                        {{ $c->taxpayer->nopol ?? '-' }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 font-bold text-slate-900">{{ $c->voucher->title ?? '-' }}</td>
                                <td class="py-3.5 px-4 font-mono text-xs font-extrabold text-[#0B1E5B] whitespace-nowrap">{{ $c->redeem_code }}</td>
                                <td class="py-3.5 px-4 text-xs font-medium text-slate-600 whitespace-nowrap">
                                    @if ($claimedWib)
                                        <span class="block font-mono font-bold text-slate-800">{{ $claimedWib->format('d M Y, H:i:s') }} WIB</span>
                                        <span class="live-elapsed block text-[10px] font-semibold text-blue-600 mt-0.5" data-ts="{{ $claimedWib->toIso8601String() }}"></span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-xs font-medium text-slate-600 whitespace-nowrap">
                                    @if ($usedWib)
                                        <span class="block font-mono font-bold text-emerald-700">{{ $usedWib->format('d M Y, H:i:s') }} WIB</span>
                                        <span class="live-elapsed block text-[10px] font-semibold text-emerald-600 mt-0.5" data-ts="{{ $usedWib->toIso8601String() }}"></span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    @if ($c->status === 'used')
                                        <span class="inline-flex items-center gap-1 bg-blue-50 text-blue-900 border border-blue-200 font-display text-[11px] font-extrabold uppercase px-3 py-1 rounded-lg">
                                            ✓ Sudah Digunakan
                                        </span>
                                    @elseif ($c->status === 'expired')
                                        <span class="inline-flex items-center gap-1 bg-red-50 text-red-800 border border-red-200 font-display text-[11px] font-extrabold uppercase px-3 py-1 rounded-lg">
                                            Kedaluwarsa
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-800 border border-emerald-200 font-display text-[11px] font-extrabold uppercase px-3 py-1 rounded-lg">
                                            Belum Dipakai
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-slate-400 font-semibold text-xs">
                                    Belum ada Wajib Pajak yang mengklaim voucher Anda.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

    </main>

    <!-- FOOTER -->
    <footer class="py-5 sm:py-6 px-4 sm:px-6 bg-white/85 backdrop-blur-md border-t border-slate-200/80 text-center text-xs font-medium text-slate-500 mt-8 sm:mt-10">
        &copy; {{ date('Y') }} <span class="font-display font-extrabold text-[#0B1E5B]">V-PASS</span> — Portal Mitra Merchant UPPD Samsat Kabupaten Pemalang.
    </footer>

    <!-- Script Real-Time WIB Clock, Live Elapsed, Scanner QR Code Kamera & SweetAlert2 Logout -->
    <script>
        function formatElapsed(diffSeconds) {
            if (diffSeconds < 5) return 'baru saja';
            if (diffSeconds < 60) return diffSeconds + ' detik lalu';
            const mins = Math.floor(diffSeconds / 60);
            if (mins < 60) return mins + ' menit lalu';
            const hours = Math.floor(mins / 60);
            if (hours < 24) return hours + ' jam lalu';
            const days = Math.floor(hours / 24);
            return days + ' hari lalu';
        }

        function updateRealTimeClocks() {
            const now = new Date();
            const clockEl = document.getElementById('wib-live-clock');
            if (clockEl) {
                const formatter = new Intl.DateTimeFormat('id-ID', {
                    timeZone: 'Asia/Jakarta',
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                    hour12: false
                });
                clockEl.textContent = '🕒 ' + formatter.format(now).replace(/\./g, ':') + ' WIB';
            }

            document.querySelectorAll('.live-elapsed').forEach((el) => {
                const ts = el.getAttribute('data-ts');
                if (!ts) return;
                const parsed = Date.parse(ts);
                if (Number.isNaN(parsed)) return;
                const diffSec = Math.max(0, Math.floor((now.getTime() - parsed) / 1000));
                el.textContent = '(' + formatElapsed(diffSec) + ')';
            });
        }

        document.addEventListener('DOMContentLoaded', function () {
            updateRealTimeClocks();
            setInterval(updateRealTimeClocks, 1000);
        });

        let html5QrcodeScanner = null;
        let isScanning = false;

        function toggleScanner() {
            const readerEl = document.getElementById('qr-reader');
            const btnEl = document.getElementById('btn-toggle-scan');

            if (!isScanning) {
                readerEl.classList.remove('hidden');
                btnEl.innerText = '✕ Tutup Kamera Scanner';

                const qrBoxSize = window.innerWidth < 400 ? 180 : 220;
                html5QrcodeScanner = new Html5Qrcode("qr-reader");
                html5QrcodeScanner.start(
                    { facingMode: "environment" },
                    { fps: 10, qrbox: { width: qrBoxSize, height: qrBoxSize } },
                    (decodedText) => {
                        document.getElementById('redeem_code_input').value = decodedText;
                        html5QrcodeScanner.stop().then(() => {
                            readerEl.classList.add('hidden');
                            isScanning = false;
                            btnEl.innerText = '📷 Buka Kamera Scan QR Code';

                            Swal.fire({
                                title: 'QR Terbaca!',
                                text: 'Memvalidasi kode ' + decodedText + '...',
                                icon: 'success',
                                timer: 800,
                                showConfirmButton: false,
                                buttonsStyling: false,
                                customClass: {
                                    popup: 'rounded-3xl border border-slate-200 shadow-2xl bg-white p-6',
                                    title: 'font-display text-2xl font-extrabold text-slate-900',
                                    htmlContainer: 'text-sm font-medium text-slate-500'
                                }
                            }).then(() => {
                                document.getElementById('redeem-form').submit();
                            });
                        });
                    },
                    (errorMessage) => { /* abaikan frame kosong */ }
                ).catch(err => {
                    Swal.fire({
                        title: 'Kamera Tidak Tersedia',
                        text: 'Tidak dapat mengakses kamera (' + err + '). Silakan ketik Kode Redeem secara manual.',
                        icon: 'error',
                        confirmButtonText: 'Oke, Mengerti',
                        buttonsStyling: false,
                        customClass: {
                            popup: 'rounded-3xl border border-slate-200 shadow-2xl bg-white p-6',
                            title: 'font-display text-xl font-extrabold text-slate-900',
                            htmlContainer: 'text-sm font-medium text-slate-500',
                            confirmButton: 'bg-[#0B1E5B] hover:bg-blue-800 text-amber-300 font-display text-xs font-extrabold uppercase tracking-wider px-5 py-3 rounded-xl cursor-pointer mt-4'
                        }
                    });
                    readerEl.classList.add('hidden');
                    isScanning = false;
                    btnEl.innerText = '📷 Buka Kamera Scan QR Code';
                });

                isScanning = true;
            } else {
                if (html5QrcodeScanner) {
                    html5QrcodeScanner.stop().then(() => {
                        readerEl.classList.add('hidden');
                        btnEl.innerText = '📷 Buka Kamera Scan QR Code';
                        isScanning = false;
                    });
                }
            }
        }

        function confirmLogout() {
            Swal.fire({
                title: 'Keluar dari Kasir?',
                text: 'Sesi portal merchant akan diakhiri dan kembali ke pilihan role.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Keluar',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                buttonsStyling: false,
                customClass: {
                    popup: 'rounded-3xl border border-slate-200 shadow-2xl bg-white p-6',
                    title: 'font-display text-2xl font-extrabold text-slate-900',
                    htmlContainer: 'text-sm font-medium text-slate-500',
                    actions: 'gap-3 mt-5',
                    confirmButton: 'bg-red-600 hover:bg-red-700 text-white font-display text-xs font-extrabold uppercase tracking-wider px-5 py-3 rounded-xl shadow-md cursor-pointer transition-all',
                    cancelButton: 'bg-slate-100 hover:bg-slate-200 text-slate-800 font-display text-xs font-extrabold uppercase tracking-wider px-5 py-3 rounded-xl cursor-pointer transition-all'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('logout-form').submit();
                }
            });
        }
    </script>
</body>
</html>