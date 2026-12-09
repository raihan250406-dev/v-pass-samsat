<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Panel Admin Samsat — V-PASS</title>
    <script src="https://cdn.tailwindcss.com"></script>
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

        .liquid-glass-pill {
            background: linear-gradient(
                180deg,
                rgba(255, 255, 255, 0.92) 0%,
                rgba(241, 245, 249, 0.74) 100%
            );
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(15, 23, 42, 0.10);
            box-shadow:
                0 4px 12px rgba(15, 23, 42, 0.05),
                inset 0 1px 0 rgba(255, 255, 255, 0.95);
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

        .animate-section {
            animation: fadeSlideUp 0.55s cubic-bezier(0.16, 1, 0.3, 1) both;
        }
    </style>
</head>
<body class="text-slate-900 min-h-dvh flex flex-col justify-between selection:bg-amber-200 selection:text-blue-950">

    <!-- ==================== FLOATING SQUIRCLE LIQUID GLASS NAVBAR ==================== -->
    <div class="sticky top-0 z-30 pt-2.5 sm:pt-4 px-3 sm:px-6 pointer-events-none">
        <header class="pointer-events-auto liquid-glass-nav max-w-7xl mx-auto rounded-2xl px-3 sm:px-6 py-2.5 flex items-center justify-between gap-2 sm:gap-3 relative overflow-hidden transition-all duration-300">
            <div class="absolute inset-x-10 top-0 h-[1.5px] bg-gradient-to-r from-transparent via-white to-transparent opacity-95 pointer-events-none"></div>

            <div class="flex items-center gap-2.5 sm:gap-3.5 relative z-10 min-w-0">
                <a href="{{ url()->current() }}" class="flex items-center gap-2.5 group shrink-0">
                    <img src="{{ asset('images/logo-vpass.png') }}" alt="V-PASS" class="h-8 sm:h-10 w-auto object-contain drop-shadow-sm group-hover:scale-105 transition-transform duration-300">
                </a>
                <div class="hidden sm:block border-l border-slate-900/15 pl-3.5 min-w-0">
                    <span class="block font-display text-[11px] font-extrabold uppercase tracking-[0.14em] text-[#0B1E5B] truncate">
                        Command Center • Administrator Samsat
                    </span>
                    <span class="block text-xs font-semibold text-slate-600 truncate">
                        UPPD Samsat Kabupaten Pemalang
                    </span>
                </div>
            </div>

            <div class="flex items-center gap-1.5 sm:gap-2.5 relative z-10 shrink-0">
                <span id="wib-live-clock" class="hidden xl:inline-flex items-center gap-1.5 bg-[#0B1E5B] text-amber-300 font-mono text-[11px] font-extrabold px-3 py-2 rounded-xl border border-blue-400/30 shadow-sm shrink-0">
                    🕒 {{ now('Asia/Jakarta')->format('d M Y, H:i:s') }} WIB
                </span>

                <span class="liquid-glass-pill hidden md:inline-flex items-center gap-2 text-[#0B1E5B] font-display text-[11px] font-extrabold uppercase tracking-wider px-3.5 py-2 rounded-xl shrink-0">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-500 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-600"></span>
                    </span>
                    <span>Live System</span>
                </span>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="shrink-0">
                    @csrf
                    <button type="button" onclick="confirmLogout()"
                        class="inline-flex items-center gap-1 sm:gap-1.5 bg-gradient-to-b from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white font-display text-[10px] sm:text-xs font-extrabold uppercase tracking-wider px-3 sm:px-4 py-2 rounded-xl border border-red-400/40 shadow-[0_6px_16px_-3px_rgba(239,68,68,0.45),inset_0_1px_0_rgba(255,255,255,0.4)] hover:-translate-y-0.5 transition-all duration-200 cursor-pointer">
                        <span>Keluar</span>
                        <span class="hidden sm:inline">&rarr;</span>
                    </button>
                </form>
            </div>
        </header>
    </div>

    <!-- KONTEN UTAMA -->
    <main class="flex-grow max-w-7xl w-full mx-auto px-3.5 sm:px-6 py-5 sm:py-9 space-y-6 sm:space-y-9">

        <!-- FLASH MESSAGES -->
        @if (session('success'))
            <div class="animate-section gpu-smooth bg-emerald-50/95 backdrop-blur-md border border-emerald-300 shadow-[0_12px_28px_-10px_rgba(16,185,129,0.28)] text-emerald-950 p-3.5 sm:p-4 rounded-2xl text-xs sm:text-sm font-bold flex items-center gap-3">
                <span class="bg-gradient-to-b from-emerald-500 to-emerald-600 text-white w-7 h-7 rounded-xl flex items-center justify-center shrink-0 font-extrabold shadow-sm">✓</span>
                <span class="break-words">{{ session('success') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="animate-section gpu-smooth bg-red-50/95 backdrop-blur-md border border-red-300 shadow-[0_12px_28px_-10px_rgba(239,68,68,0.25)] text-red-950 p-3.5 sm:p-4 rounded-2xl text-xs sm:text-sm font-bold flex items-center gap-3">
                <span class="bg-gradient-to-b from-red-500 to-red-600 text-white w-7 h-7 rounded-xl flex items-center justify-center shrink-0 font-extrabold shadow-sm">!</span>
                <span class="break-words">{{ $errors->first() }}</span>
            </div>
        @endif

        <!-- STATISTIK RINGKAS (BENTO EXECUTIVE GLASS) -->
        <section class="animate-section gpu-smooth grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 sm:gap-5">
            <div class="bg-white/95 backdrop-blur-md p-4 sm:p-5 rounded-3xl border border-slate-200/90 shadow-[0_16px_36px_-14px_rgba(11,30,91,0.12)] hover:-translate-y-0.5 transition-all min-w-0">
                <span class="block font-display text-[9px] sm:text-[10px] font-extrabold uppercase tracking-[0.14em] text-slate-400 truncate">Mitra Merchant</span>
                <p class="font-display text-2xl sm:text-3xl font-extrabold text-[#0B1E5B] mt-1 sm:mt-1.5">{{ $stats['total_merchants'] }}</p>
            </div>

            <div class="bg-gradient-to-br from-amber-50 to-yellow-100/80 backdrop-blur-md p-4 sm:p-5 rounded-3xl border border-amber-300/80 shadow-[0_16px_36px_-14px_rgba(245,158,11,0.22)] hover:-translate-y-0.5 transition-all min-w-0">
                <span class="block font-display text-[9px] sm:text-[10px] font-extrabold uppercase tracking-[0.14em] text-amber-900 truncate">Voucher Pending</span>
                <p class="font-display text-2xl sm:text-3xl font-extrabold text-amber-950 mt-1 sm:mt-1.5">{{ $stats['pending_vouchers'] }}</p>
            </div>

            <div class="bg-white/95 backdrop-blur-md p-4 sm:p-5 rounded-3xl border border-slate-200/90 shadow-[0_16px_36px_-14px_rgba(11,30,91,0.12)] hover:-translate-y-0.5 transition-all min-w-0">
                <span class="block font-display text-[9px] sm:text-[10px] font-extrabold uppercase tracking-[0.14em] text-slate-400 truncate">Data Wajib Pajak</span>
                <p class="font-display text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1 sm:mt-1.5">{{ $stats['total_taxpayers'] }}</p>
            </div>

            <div class="bg-gradient-to-br from-[#0B1E5B] to-[#132E85] text-white p-4 sm:p-5 rounded-3xl border border-blue-400/25 shadow-[0_16px_36px_-14px_rgba(11,30,91,0.38)] hover:-translate-y-0.5 transition-all min-w-0">
                <span class="block font-display text-[9px] sm:text-[10px] font-extrabold uppercase tracking-[0.14em] text-amber-300 truncate">Total Klaim</span>
                <p class="font-display text-2xl sm:text-3xl font-extrabold text-white mt-1 sm:mt-1.5">{{ $stats['total_claims'] }}</p>
            </div>

            <div class="bg-gradient-to-br from-emerald-50 to-emerald-100/80 backdrop-blur-md p-4 sm:p-5 rounded-3xl border border-emerald-300/80 shadow-[0_16px_36px_-14px_rgba(16,185,129,0.22)] hover:-translate-y-0.5 transition-all col-span-2 sm:col-span-2 lg:col-span-1 min-w-0">
                <span class="block font-display text-[9px] sm:text-[10px] font-extrabold uppercase tracking-[0.14em] text-emerald-800 truncate">Sudah Diredeem</span>
                <p class="font-display text-2xl sm:text-3xl font-extrabold text-emerald-950 mt-1 sm:mt-1.5">{{ $stats['used_claims'] }}</p>
            </div>
        </section>

        <!-- 1. APPROVAL VOUCHER MERCHANT -->
        <section class="animate-section gpu-smooth bg-white/95 backdrop-blur-md rounded-3xl p-5 sm:p-7 border border-slate-200/90 shadow-[0_18px_42px_-16px_rgba(11,30,91,0.12)] min-w-0">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-4 sm:mb-5">
                <div>
                    <div class="inline-flex items-center gap-2 bg-blue-50 border border-blue-200/80 text-[#0B1E5B] font-display text-[10px] font-extrabold uppercase tracking-[0.14em] px-3 py-1 rounded-lg mb-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                        <span>Moderasi Promo UMKM</span>
                    </div>
                    <h2 class="font-display text-lg sm:text-2xl font-extrabold text-slate-900 tracking-tight">Persetujuan (Approval) Voucher Merchant</h2>
                </div>
            </div>

            <div class="overflow-x-auto rounded-2xl border border-slate-200/90">
                <table class="w-full min-w-[740px] text-left border-collapse text-xs sm:text-sm">
                    <thead>
                        <tr class="bg-gradient-to-r from-[#0B1E5B] to-[#132E85] text-amber-300 font-display text-[11px] uppercase tracking-wider">
                            <th class="py-3.5 px-4">Merchant</th>
                            <th class="py-3.5 px-4">Judul & Benefit</th>
                            <th class="py-3.5 px-4">Kuota</th>
                            <th class="py-3.5 px-4">Batas Waktu</th>
                            <th class="py-3.5 px-4">Status</th>
                            <th class="py-3.5 px-4 text-right">Aksi Admin</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/80 bg-white">
                        @forelse ($vouchers as $v)
                            @php $vStatus = strtolower((string) ($v->status ?? 'pending')); @endphp
                            <tr class="hover:bg-slate-50/90 transition-colors">
                                <td class="py-3.5 px-4 font-display font-extrabold text-slate-900">{{ $v->merchant->merchant_name ?? '-' }}</td>
                                <td class="py-3.5 px-4">
                                    <span class="font-bold text-slate-900 block">{{ $v->title }}</span>
                                    <span class="inline-block bg-amber-100 text-amber-950 font-display text-[10px] font-extrabold uppercase px-2.5 py-0.5 rounded-lg border border-amber-300/80 mt-1">{{ $v->discount_label }}</span>
                                </td>
                                <td class="py-3.5 px-4 font-display font-extrabold text-[#0B1E5B] whitespace-nowrap">{{ $v->claimed_count }} / {{ $v->quota }}</td>
                                <td class="py-3.5 px-4 text-xs font-semibold text-slate-500">Klaim {{ $v->max_claim_days }} hr • Pakai {{ $v->max_use_days }} hr</td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    @if ($vStatus === 'approved')
                                        <span class="inline-block bg-emerald-50 text-emerald-800 font-display text-[10px] font-extrabold uppercase px-3 py-1 rounded-xl border border-emerald-300">✓ Approved</span>
                                    @elseif ($vStatus === 'rejected')
                                        <span class="inline-block bg-red-50 text-red-800 font-display text-[10px] font-extrabold uppercase px-3 py-1 rounded-xl border border-red-300">✕ Rejected</span>
                                    @else
                                        <span class="inline-block bg-amber-50 text-amber-900 font-display text-[10px] font-extrabold uppercase px-3 py-1 rounded-xl border border-amber-300">⏳ Pending</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-right space-x-1.5 whitespace-nowrap">
                                    @if ($vStatus !== 'approved')
                                        <form action="{{ route('admin.vouchers.approve', $v->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="bg-emerald-500 hover:bg-emerald-600 text-white font-display text-[11px] font-extrabold uppercase px-3 py-1.5 rounded-xl shadow-sm hover:-translate-y-0.5 transition-all cursor-pointer">
                                                Approve
                                            </button>
                                        </form>
                                    @endif
                                    @if ($vStatus !== 'rejected')
                                        <form action="{{ route('admin.vouchers.reject', $v->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="bg-amber-300 hover:bg-amber-400 text-slate-950 font-display text-[11px] font-extrabold uppercase px-3 py-1.5 rounded-xl border border-amber-400/70 shadow-sm hover:-translate-y-0.5 transition-all cursor-pointer">
                                                Tolak
                                            </button>
                                        </form>
                                    @endif
                                    <form id="del-voucher-{{ $v->id }}" action="{{ route('admin.vouchers.delete', $v->id) }}" method="POST" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="button" onclick="confirmDelete('del-voucher-{{ $v->id }}', 'Hapus Voucher?', 'Voucher {{ addslashes($v->title) }} akan dihapus permanen.')" class="bg-red-500 hover:bg-red-600 text-white font-display text-[11px] font-extrabold uppercase px-3 py-1.5 rounded-xl shadow-sm hover:-translate-y-0.5 transition-all cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-slate-500 font-semibold text-xs">Belum ada data voucher.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <!-- GRID KELOLA AKUN MERCHANT & DATA WAJIB PAJAK -->
        <div class="animate-section gpu-smooth grid grid-cols-1 lg:grid-cols-2 gap-5 sm:gap-7">

            <!-- 2. KELOLA AKUN MERCHANT -->
            <section class="bg-white/95 backdrop-blur-md rounded-3xl p-5 sm:p-7 border border-slate-200/90 shadow-[0_18px_42px_-16px_rgba(11,30,91,0.12)] space-y-4 sm:space-y-5 min-w-0">
                <div>
                    <div class="inline-flex items-center gap-2 bg-amber-100/90 border border-amber-300/80 text-amber-950 font-display text-[10px] font-extrabold uppercase tracking-[0.14em] px-3 py-1 rounded-lg mb-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                        <span>Akses Mitra UMKM</span>
                    </div>
                    <h2 class="font-display text-lg sm:text-2xl font-extrabold text-slate-900 tracking-tight">Kelola Akun Merchant</h2>
                </div>

                <!-- Form Tambah Akun Merchant -->
                <form action="{{ route('admin.merchants.store') }}" method="POST" class="bg-slate-50/90 p-4 sm:p-5 rounded-2xl border border-slate-200/90 space-y-3">
                    @csrf
                    <p class="font-display text-xs font-extrabold uppercase tracking-wider text-[#0B1E5B]">+ Buat Akun Login Merchant Baru</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <input type="text" name="merchant_name" placeholder="Nama Toko / Usaha" required class="px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 focus:border-[#0B1E5B] focus:ring-2 focus:ring-blue-500/15 focus:outline-none text-base sm:text-xs font-semibold">
                        <input type="text" name="name" placeholder="Nama PIC / Kasir" required class="px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 focus:border-[#0B1E5B] focus:ring-2 focus:ring-blue-500/15 focus:outline-none text-base sm:text-xs font-semibold">
                        <input type="email" name="email" placeholder="Email Login Merchant" required class="px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 focus:border-[#0B1E5B] focus:ring-2 focus:ring-blue-500/15 focus:outline-none text-base sm:text-xs font-semibold">

                        <!-- Input Password dengan Tombol Lihat Password -->
                        <div class="relative">
                            <input type="password" id="merchant-password" name="password" placeholder="Password (min 6 karakter)" required class="w-full pl-3.5 pr-10 py-2.5 rounded-xl bg-white border border-slate-300 focus:border-[#0B1E5B] focus:ring-2 focus:ring-blue-500/15 focus:outline-none text-base sm:text-xs font-semibold">
                            <button type="button" onclick="toggleMerchantPass()" title="Lihat / Sembunyikan Password" class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-500 hover:text-slate-900 cursor-pointer">
                                <svg id="eye-open" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg id="eye-closed" class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                            </button>
                        </div>
                    </div>
                    <input type="text" name="merchant_address" placeholder="Alamat Outlet Merchant (Opsional)" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 focus:border-[#0B1E5B] focus:ring-2 focus:ring-blue-500/15 focus:outline-none text-base sm:text-xs font-medium">
                    <button type="submit" class="w-full bg-gradient-to-b from-[#132E85] to-[#0B1E5B] hover:from-[#193BB0] hover:to-[#0F2773] text-amber-300 hover:text-white font-display text-xs font-extrabold uppercase tracking-wider py-3 px-4 rounded-xl shadow-[0_10px_24px_-6px_rgba(11,30,91,0.42)] hover:-translate-y-0.5 transition-all cursor-pointer">
                        Simpan Akun Merchant &rarr;
                    </button>
                </form>

                <!-- Tabel Daftar Merchant -->
                <div class="overflow-x-auto rounded-2xl border border-slate-200/90">
                    <table class="w-full min-w-[500px] text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-gradient-to-r from-[#0B1E5B] to-[#132E85] text-amber-300 font-display uppercase tracking-wider">
                                <th class="py-3 px-3">Merchant</th>
                                <th class="py-3 px-3">Email</th>
                                <th class="py-3 px-3">Status</th>
                                <th class="py-3 px-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200/80 bg-white">
                            @foreach ($merchants as $m)
                                <tr class="hover:bg-slate-50/90 transition-colors">
                                    <td class="py-3 px-3 font-extrabold text-slate-900">{{ $m->merchant_name }}</td>
                                    <td class="py-3 px-3 font-medium text-slate-500">{{ $m->email }}</td>
                                    <td class="py-3 px-3 whitespace-nowrap">
                                        <span class="{{ $m->is_active ? 'bg-emerald-50 text-emerald-800 border-emerald-300' : 'bg-red-50 text-red-800 border-red-300' }} font-display text-[10px] font-extrabold uppercase px-2.5 py-0.5 rounded-lg border">
                                            {{ $m->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-3 text-right space-x-1 whitespace-nowrap">
                                        <form action="{{ route('admin.merchants.toggle', $m->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="bg-slate-100 hover:bg-amber-200 text-slate-900 font-display text-[10px] font-extrabold uppercase px-2.5 py-1 rounded-lg border border-slate-200 cursor-pointer transition-colors">
                                                {{ $m->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                        <form id="del-merchant-{{ $m->id }}" action="{{ route('admin.merchants.delete', $m->id) }}" method="POST" class="inline">
                                            @csrf @method('DELETE')
                                            <button type="button" onclick="confirmDelete('del-merchant-{{ $m->id }}', 'Hapus Akun Merchant?', 'Akun {{ addslashes($m->merchant_name) }} beserta vouchernya akan dihapus.')" class="bg-red-500 hover:bg-red-600 text-white font-display text-[10px] font-extrabold uppercase px-2.5 py-1 rounded-lg cursor-pointer transition-colors">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- 3. KELOLA DATA WAJIB PAJAK -->
            <section class="bg-white/95 backdrop-blur-md rounded-3xl p-5 sm:p-7 border border-slate-200/90 shadow-[0_18px_42px_-16px_rgba(11,30,91,0.12)] space-y-4 sm:space-y-5 min-w-0">
                <div>
                    <div class="inline-flex items-center gap-2 bg-blue-50 border border-blue-200/80 text-[#0B1E5B] font-display text-[10px] font-extrabold uppercase tracking-[0.14em] px-3 py-1 rounded-lg mb-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                        <span>Database Samsat</span>
                    </div>
                    <h2 class="font-display text-lg sm:text-2xl font-extrabold text-slate-900 tracking-tight">Kelola Data Wajib Pajak</h2>
                </div>

                <!-- Form Input Data Wajib Pajak -->
                <form action="{{ route('admin.taxpayers.store') }}" method="POST" class="bg-slate-50/90 p-4 sm:p-5 rounded-2xl border border-slate-200/90 space-y-3">
                    @csrf
                    <p class="font-display text-xs font-extrabold uppercase tracking-wider text-[#0B1E5B]">+ Tambah / Perbarui Wajib Pajak Lunas Pajak</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <input type="text" name="nopol" id="admin-nopol-input" placeholder="Nopol (Contoh: G 4567 XY)" maxlength="11" required class="px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 focus:border-[#0B1E5B] focus:ring-2 focus:ring-blue-500/15 focus:outline-none font-display text-base sm:text-xs font-extrabold uppercase">
                        <input type="text" name="chassis_last_5" placeholder="5 Digit Rangka (98765)" maxlength="5" required class="px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 focus:border-[#0B1E5B] focus:ring-2 focus:ring-blue-500/15 focus:outline-none font-mono text-base sm:text-xs font-extrabold uppercase">
                        <input type="text" name="owner_name" placeholder="Nama Pemilik Kendaraan" class="px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 focus:border-[#0B1E5B] focus:ring-2 focus:ring-blue-500/15 focus:outline-none text-base sm:text-xs font-semibold">
                        <div>
                            <input type="date" name="tax_paid_date" value="{{ date('Y-m-d') }}" required class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-300 focus:border-[#0B1E5B] focus:ring-2 focus:ring-blue-500/15 focus:outline-none text-base sm:text-xs font-semibold">
                        </div>
                    </div>
                    <button type="submit" class="w-full bg-gradient-to-r from-amber-300 via-yellow-300 to-amber-300 hover:from-amber-200 hover:to-yellow-200 text-slate-950 font-display text-xs font-extrabold uppercase tracking-wider py-3 px-4 rounded-xl border border-amber-400/70 shadow-[0_8px_20px_-6px_rgba(245,158,11,0.35)] hover:-translate-y-0.5 transition-all cursor-pointer">
                        Simpan Data Wajib Pajak &rarr;
                    </button>
                </form>

                <!-- Tabel Daftar Wajib Pajak -->
                <div class="overflow-x-auto rounded-2xl border border-slate-200/90">
                    <table class="w-full min-w-[460px] text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-gradient-to-r from-[#0B1E5B] to-[#132E85] text-amber-300 font-display uppercase tracking-wider">
                                <th class="py-3 px-3">Nopol</th>
                                <th class="py-3 px-3">5 Digit Rangka</th>
                                <th class="py-3 px-3">Tgl Bayar Pajak</th>
                                <th class="py-3 px-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200/80 bg-white">
                            @foreach ($taxpayers as $tp)
                                <tr class="hover:bg-slate-50/90 transition-colors">
                                    <td class="py-3 px-3 whitespace-nowrap">
                                        <span class="font-mono font-extrabold text-[#0B1E5B] bg-amber-100 px-2.5 py-0.5 rounded-lg border border-amber-300/80">
                                            {{ $tp->nopol }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-3 font-mono font-extrabold text-slate-800 whitespace-nowrap">{{ $tp->chassis_last_5 }}</td>
                                    <td class="py-3 px-3 font-medium text-slate-500 whitespace-nowrap">{{ \Carbon\Carbon::parse($tp->tax_paid_date)->setTimezone('Asia/Jakarta')->format('d M Y') }}</td>
                                    <td class="py-3 px-3 text-right whitespace-nowrap">
                                        <form id="del-tp-{{ $tp->id }}" action="{{ route('admin.taxpayers.delete', $tp->id) }}" method="POST" class="inline">
                                            @csrf @method('DELETE')
                                            <button type="button" onclick="confirmDelete('del-tp-{{ $tp->id }}', 'Hapus Wajib Pajak?', 'Data Nopol {{ addslashes($tp->nopol) }} akan dihapus dari sistem.')" class="bg-red-500 hover:bg-red-600 text-white font-display text-[10px] font-extrabold uppercase px-2.5 py-1 rounded-lg cursor-pointer transition-colors">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

        </div>

        <!-- 4. MONITORING SELURUH TRANSAKSI KLAIM -->
        <section class="animate-section gpu-smooth bg-white/95 backdrop-blur-md rounded-3xl p-5 sm:p-7 border border-slate-200/90 shadow-[0_18px_42px_-16px_rgba(11,30,91,0.12)] min-w-0">
            <div class="mb-4 sm:mb-5">
                <div class="inline-flex items-center gap-2 bg-emerald-50 border border-emerald-200 text-emerald-800 font-display text-[10px] font-extrabold uppercase tracking-[0.14em] px-3 py-1 rounded-lg mb-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    <span>Audit Real-Time • WIB</span>
                </div>
                <h2 class="font-display text-lg sm:text-2xl font-extrabold text-slate-900 tracking-tight">Monitoring Seluruh Transaksi Klaim (Lintas Merchant)</h2>
            </div>

            <div class="overflow-x-auto rounded-2xl border border-slate-200/90">
                <table class="w-full min-w-[780px] text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-gradient-to-r from-[#0B1E5B] to-[#132E85] text-amber-300 font-display uppercase tracking-wider">
                            <th class="py-3.5 px-4">Nopol</th>
                            <th class="py-3.5 px-4">Merchant</th>
                            <th class="py-3.5 px-4">Voucher</th>
                            <th class="py-3.5 px-4">Kode Redeem</th>
                            <th class="py-3.5 px-4">Waktu Klaim</th>
                            <th class="py-3.5 px-4">Waktu Pakai</th>
                            <th class="py-3.5 px-4">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/80 bg-white">
                        @forelse ($claims as $c)
                            @php
                                $cStatus = strtolower((string) ($c->status ?? 'claimed'));
                                $claimedWib = $c->claimed_at ? \Carbon\Carbon::parse($c->claimed_at)->setTimezone('Asia/Jakarta') : null;
                                $usedWib = $c->used_at ? \Carbon\Carbon::parse($c->used_at)->setTimezone('Asia/Jakarta') : null;
                            @endphp
                            <tr class="hover:bg-slate-50/90 transition-colors">
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="font-mono font-extrabold text-[#0B1E5B] bg-amber-100 px-2.5 py-1 rounded-lg border border-amber-300/80">
                                        {{ $c->taxpayer->nopol ?? '-' }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 font-extrabold text-slate-900">{{ $c->voucher->merchant->merchant_name ?? '-' }}</td>
                                <td class="py-3.5 px-4 font-semibold text-slate-700">{{ $c->voucher->title ?? '-' }}</td>
                                <td class="py-3.5 px-4 font-mono font-extrabold text-[#0B1E5B] whitespace-nowrap">{{ $c->redeem_code }}</td>
                                <td class="py-3.5 px-4 font-medium text-slate-600 whitespace-nowrap">
                                    @if ($claimedWib)
                                        <span class="block font-mono font-bold text-slate-800">{{ $claimedWib->format('d M Y, H:i:s') }} WIB</span>
                                        <span class="live-elapsed block text-[10px] font-semibold text-blue-600 mt-0.5" data-ts="{{ $claimedWib->toIso8601String() }}"></span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 font-medium text-slate-600 whitespace-nowrap">
                                    @if ($usedWib)
                                        <span class="block font-mono font-bold text-emerald-700">{{ $usedWib->format('d M Y, H:i:s') }} WIB</span>
                                        <span class="live-elapsed block text-[10px] font-semibold text-emerald-600 mt-0.5" data-ts="{{ $usedWib->toIso8601String() }}"></span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="inline-block px-3 py-1 rounded-xl font-display text-[10px] font-extrabold uppercase border {{ $cStatus === 'used' ? 'bg-emerald-50 text-emerald-800 border-emerald-300' : ($cStatus === 'expired' ? 'bg-red-50 text-red-800 border-red-300' : 'bg-blue-50 text-blue-800 border-blue-300') }}">
                                        {{ strtoupper($cStatus) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-slate-500 font-semibold">Belum ada transaksi klaim di sistem.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

    </main>

    <!-- FOOTER -->
    <footer class="py-5 sm:py-6 px-4 sm:px-6 bg-white/85 backdrop-blur-md border-t border-slate-200/80 text-center text-xs font-medium text-slate-500 mt-8 sm:mt-10">
        &copy; {{ date('Y') }} <span class="font-display font-extrabold text-[#0B1E5B]">V-PASS</span> — Panel Administrator UPPD Samsat Kabupaten Pemalang.
    </footer>

    <!-- Script Auto-Format Nopol, Toggle Password, Jam WIB Real-Time & SweetAlert2 -->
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

        function toggleMerchantPass() {
            const input = document.getElementById('merchant-password');
            const eyeOpen = document.getElementById('eye-open');
            const eyeClosed = document.getElementById('eye-closed');

            if (input.type === 'password') {
                input.type = 'text';
                eyeOpen.classList.add('hidden');
                eyeClosed.classList.remove('hidden');
            } else {
                input.type = 'password';
                eyeOpen.classList.remove('hidden');
                eyeClosed.classList.add('hidden');
            }
        }

        const adminNopol = document.getElementById('admin-nopol-input');
        if (adminNopol) {
            adminNopol.addEventListener('input', function (e) {
                let raw = e.target.value.toUpperCase().replace(/[^A-Z0-9]/g, '');
                let match = raw.match(/^([A-Z]{1,2})([0-9]{0,4})([A-Z]{0,3})$/);
                if (match) {
                    let formatted = match[1];
                    if (match[2]) formatted += ' ' + match[2];
                    if (match[3]) formatted += ' ' + match[3];
                    e.target.value = formatted;
                } else {
                    e.target.value = raw.slice(0, 9);
                }
            });
        }

        function confirmDelete(formId, title, text) {
            Swal.fire({
                title: title,
                text: text,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                buttonsStyling: false,
                customClass: {
                    popup: 'rounded-3xl border border-slate-200 shadow-[0_24px_54px_-12px_rgba(11,30,91,0.28)] bg-white p-6',
                    title: 'font-display text-2xl font-extrabold text-slate-900',
                    htmlContainer: 'text-sm font-medium text-slate-500',
                    actions: 'gap-3 mt-5',
                    confirmButton: 'bg-gradient-to-b from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white font-display text-xs font-extrabold uppercase tracking-wider px-5 py-3 rounded-xl shadow-[0_8px_20px_-6px_rgba(239,68,68,0.45)] cursor-pointer transition-all',
                    cancelButton: 'bg-slate-100 hover:bg-slate-200 text-slate-800 font-display text-xs font-extrabold uppercase tracking-wider px-5 py-3 rounded-xl border border-slate-200 cursor-pointer transition-all'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(formId).submit();
                }
            });
        }

        function confirmLogout() {
            Swal.fire({
                title: 'Keluar dari Panel Admin?',
                text: 'Sesi Administrator Samsat akan diakhiri dan kembali ke pilihan role.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Keluar',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                buttonsStyling: false,
                customClass: {
                    popup: 'rounded-3xl border border-slate-200 shadow-[0_24px_54px_-12px_rgba(11,30,91,0.28)] bg-white p-6',
                    title: 'font-display text-2xl font-extrabold text-slate-900',
                    htmlContainer: 'text-sm font-medium text-slate-500',
                    actions: 'gap-3 mt-5',
                    confirmButton: 'bg-gradient-to-b from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white font-display text-xs font-extrabold uppercase tracking-wider px-5 py-3 rounded-xl shadow-[0_8px_20px_-6px_rgba(239,68,68,0.45)] cursor-pointer transition-all',
                    cancelButton: 'bg-slate-100 hover:bg-slate-200 text-slate-800 font-display text-xs font-extrabold uppercase tracking-wider px-5 py-3 rounded-xl border border-slate-200 cursor-pointer transition-all'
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