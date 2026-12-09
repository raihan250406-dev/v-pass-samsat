<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Dashboard Wajib Pajak — V-PASS Samsat Pemalang</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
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
                rgba(255, 255, 255, 0.90) 0%,
                rgba(241, 245, 249, 0.70) 100%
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

        /* Coakan Tiket Halus Tanpa Garis Hitam Tebal */
        .ticket-notch {
            position: relative;
        }
        .ticket-notch::before,
        .ticket-notch::after {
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
        .ticket-notch::before { left: -26px; }
        .ticket-notch::after { right: -26px; }
        @media (min-width: 640px) {
            .ticket-notch::before { left: -34px; }
            .ticket-notch::after { right: -34px; }
        }
    </style>
</head>
<body class="text-slate-900 min-h-dvh flex flex-col justify-between selection:bg-amber-200 selection:text-blue-950">

    @php
        $nowWib = now('Asia/Jakarta');
        $currentTaxpayer = $taxpayer ?? auth('taxpayer')->user() ?? auth()->user();

        // Deteksi otomatis seluruh data kendaraan & wajib pajak dari tabel taxpayers
        $displayPlate = $currentTaxpayer->nopol
            ?? $currentTaxpayer->plat_nomor
            ?? $currentTaxpayer->license_plate
            ?? $currentTaxpayer->plate_number
            ?? 'WAJIB PAJAK';

        $ownerName = $currentTaxpayer->nama_pemilik
            ?? $currentTaxpayer->owner_name
            ?? $currentTaxpayer->nama
            ?? $currentTaxpayer->name
            ?? 'Wajib Pajak Samsat';

        $vehicleBrand = $currentTaxpayer->merk_kendaraan
            ?? $currentTaxpayer->vehicle_brand
            ?? $currentTaxpayer->merk
            ?? $currentTaxpayer->brand
            ?? $currentTaxpayer->tipe_kendaraan
            ?? $currentTaxpayer->vehicle_model
            ?? $currentTaxpayer->jenis_kendaraan
            ?? $currentTaxpayer->vehicle_type
            ?? 'Kendaraan Bermotor';

        $rawChassis = $currentTaxpayer->no_rangka
            ?? $currentTaxpayer->nomor_rangka
            ?? $currentTaxpayer->chassis_number
            ?? $currentTaxpayer->last_5_chassis
            ?? $currentTaxpayer->rangka
            ?? null;
        $chassisDisplay = $rawChassis
            ? (strlen((string) $rawChassis) > 5 ? '•••••' . substr((string) $rawChassis, -5) : '•••••' . $rawChassis)
            : 'TERVERIFIKASI';

        $taxPaidRaw = $currentTaxpayer->tanggal_bayar
            ?? $currentTaxpayer->tgl_bayar
            ?? $currentTaxpayer->paid_at
            ?? $currentTaxpayer->tax_paid_at
            ?? $currentTaxpayer->created_at
            ?? null;
        $taxPaidFormatted = $taxPaidRaw
            ? \Carbon\Carbon::parse($taxPaidRaw)->setTimezone('Asia/Jakarta')->format('d M Y')
            : $nowWib->format('d M Y');

        $officeLocation = $currentTaxpayer->lokasi_samsat
            ?? $currentTaxpayer->samsat_office
            ?? 'UPPD Samsat Kab. Pemalang';

        // 1. Ambil Semua Klaim Milik Wajib Pajak
        $rawClaims = $allClaims ?? $claimedVouchers ?? $claims ?? $myClaims ?? $myVouchers ?? null;
        if ($rawClaims === null && $currentTaxpayer) {
            if (method_exists($currentTaxpayer, 'claimedVouchers')) {
                $rawClaims = $currentTaxpayer->claimedVouchers()->with('voucher.merchant')->latest()->get();
            } elseif (method_exists($currentTaxpayer, 'claims')) {
                $rawClaims = $currentTaxpayer->claims()->with('voucher.merchant')->latest()->get();
            } elseif (class_exists(\App\Models\VoucherClaim::class)) {
                $rawClaims = \App\Models\VoucherClaim::with('voucher.merchant')->where('taxpayer_id', $currentTaxpayer->id)->latest()->get();
            } elseif (class_exists(\App\Models\ClaimedVoucher::class)) {
                $rawClaims = \App\Models\ClaimedVoucher::with('voucher.merchant')->where('taxpayer_id', $currentTaxpayer->id)->latest()->get();
            }
        }

        if ($rawClaims instanceof \Illuminate\Database\Eloquent\Collection) {
            $rawClaims->loadMissing('voucher.merchant');
        }

        $allClaims = collect($rawClaims ?? []);

        // ID voucher yang sudah dipakai ('used' atau ada used_at) -> masuk Riwayat & keluar dari katalog
        $usedVoucherIds = $allClaims->filter(function ($claim) {
            $st = strtolower((string) ($claim->status ?? ''));
            return $st === 'used' || !empty($claim->used_at);
        })->pluck('voucher_id')->filter()->flip();

        // 2. Normalisasi Katalog Voucher
        if (isset($processedVouchers)) {
            $availableList = collect($processedVouchers)->reject(function ($item) use ($usedVoucherIds) {
                $id = is_array($item) ? ($item['id'] ?? null) : ($item->id ?? null);
                return $id !== null && $usedVoucherIds->has($id);
            })->map(function ($item) use ($nowWib) {
                $isArray = is_array($item);
                $id = $isArray ? ($item['id'] ?? null) : ($item->id ?? null);
                $title = $isArray ? ($item['title'] ?? 'Voucher Promo') : ($item->title ?? 'Voucher Promo');
                $discountLabel = $isArray ? ($item['discount_label'] ?? 'PROMO') : ($item->discount_label ?? 'PROMO');
                $merchantName = $isArray
                    ? ($item['merchant_name'] ?? 'Mitra Samsat')
                    : ($item->merchant->merchant_name ?? 'Mitra Samsat');
                $description = $isArray ? ($item['description'] ?? '') : ($item->description ?? '');
                $claimDays = max(1, (int) ($isArray ? ($item['max_claim_days'] ?? 7) : ($item->max_claim_days ?? 7)));
                $maxUseDays = max(1, (int) ($isArray ? ($item['max_use_days'] ?? 7) : ($item->max_use_days ?? 7)));
                $hasClaimed = $isArray ? (bool) ($item['has_claimed'] ?? false) : false;

                $issuedRaw = $isArray
                    ? ($item['approved_at'] ?? $item['created_at'] ?? null)
                    : ($item->approved_at ?? $item->updated_at ?? $item->created_at ?? null);

                $issuedWib = $issuedRaw
                    ? \Carbon\Carbon::parse($issuedRaw)->setTimezone('Asia/Jakarta')
                    : $nowWib->copy();

                $deadlineIso = $isArray && !empty($item['claim_deadline_iso'])
                    ? $item['claim_deadline_iso']
                    : $issuedWib->copy()->addDays($claimDays)->endOfDay()->toIso8601String();

                $isClaimExpired = $isArray && array_key_exists('is_claim_expired', $item)
                    ? (bool) $item['is_claim_expired']
                    : $nowWib->greaterThan(\Carbon\Carbon::parse($deadlineIso));

                return [
                    'id' => $id,
                    'title' => $title,
                    'discount_label' => $discountLabel,
                    'merchant_name' => $merchantName,
                    'description' => $description,
                    'max_claim_days' => $claimDays,
                    'max_use_days' => $maxUseDays,
                    'has_claimed' => $hasClaimed,
                    'claim_deadline_iso' => $deadlineIso,
                    'is_claim_expired' => $isClaimExpired,
                ];
            })->values();
        } else {
            $rawAvailable = $availableVouchers ?? $activeVouchers ?? $vouchers ?? $catalogVouchers ?? $promos ?? null;
            if (($rawAvailable === null || collect($rawAvailable)->isEmpty()) && class_exists(\App\Models\Voucher::class)) {
                $rawAvailable = \App\Models\Voucher::where('status', 'approved')
                    ->whereColumn('claimed_count', '<', 'quota')
                    ->with('merchant')
                    ->latest()
                    ->get();
            }

            $availableList = collect($rawAvailable ?? [])->reject(function ($voucher) use ($usedVoucherIds) {
                return $usedVoucherIds->has($voucher->id);
            })->map(function ($voucher) use ($nowWib, $allClaims) {
                $claimDays = max(1, (int) ($voucher->max_claim_days ?? 7));
                $issuedRaw = $voucher->approved_at ?? $voucher->updated_at ?? $voucher->created_at;
                $issuedWib = $issuedRaw
                    ? \Carbon\Carbon::parse($issuedRaw)->setTimezone('Asia/Jakarta')
                    : $nowWib->copy();

                $deadlineWib = $issuedWib->copy()->addDays($claimDays)->endOfDay();
                $hasActiveClaim = $allClaims->contains(function ($c) use ($voucher) {
                    $st = strtolower((string) ($c->status ?? ''));
                    return $c->voucher_id == $voucher->id && $st !== 'used' && empty($c->used_at);
                });

                return [
                    'id' => $voucher->id,
                    'title' => $voucher->title,
                    'discount_label' => $voucher->discount_label,
                    'merchant_name' => $voucher->merchant->merchant_name ?? 'Mitra Samsat',
                    'description' => $voucher->description,
                    'max_claim_days' => $claimDays,
                    'max_use_days' => max(1, (int) ($voucher->max_use_days ?? 7)),
                    'has_claimed' => $hasActiveClaim,
                    'claim_deadline_iso' => $deadlineWib->toIso8601String(),
                    'is_claim_expired' => $nowWib->greaterThan($deadlineWib),
                ];
            })->values();
        }

        // 3. Pisahkan E-Voucher Siap Pakai vs Arsip Riwayat
        $activeClaims = $allClaims->filter(function ($claim) use ($nowWib) {
            $st = strtolower((string) ($claim->status ?? ''));
            $isUsed = ($st === 'used' || !empty($claim->used_at));
            if ($isUsed) {
                return false;
            }
            $deadlineRaw = $claim->use_deadline ?? $claim->expires_at ?? null;
            $expiresAt = $deadlineRaw ? \Carbon\Carbon::parse($deadlineRaw)->setTimezone('Asia/Jakarta') : null;
            $isExpired = ($st === 'expired') || ($expiresAt && $nowWib->greaterThan($expiresAt));

            return !$isExpired;
        })->values();

        $historyClaims = $allClaims->filter(function ($claim) use ($nowWib) {
            $st = strtolower((string) ($claim->status ?? ''));
            $isUsed = ($st === 'used' || !empty($claim->used_at));
            if ($isUsed) {
                return true;
            }
            $deadlineRaw = $claim->use_deadline ?? $claim->expires_at ?? null;
            $expiresAt = $deadlineRaw ? \Carbon\Carbon::parse($deadlineRaw)->setTimezone('Asia/Jakarta') : null;
            return ($st === 'expired') || ($expiresAt && $nowWib->greaterThan($expiresAt));
        })->values();

        $isArchivePage = request()->query('page') === 'riwayat';
    @endphp

    <!-- ==================== FLOATING SQUIRCLE LIQUID GLASS NAVBAR ==================== -->
    <div class="sticky top-0 z-30 pt-2.5 sm:pt-4 px-3 sm:px-6 pointer-events-none">
        <header class="pointer-events-auto liquid-glass-nav max-w-6xl mx-auto rounded-2xl px-3 sm:px-6 py-2 sm:py-2.5 flex items-center justify-between gap-2 relative overflow-hidden transition-all duration-300">
            <div class="absolute inset-x-10 top-0 h-[1.5px] bg-gradient-to-r from-transparent via-white to-transparent opacity-95 pointer-events-none"></div>

            <div class="flex items-center gap-2.5 sm:gap-3.5 relative z-10 min-w-0">
                <a href="{{ url()->current() }}" class="flex items-center gap-2 group shrink-0">
                    <img src="{{ asset('images/logo-vpass.png') }}" alt="V-PASS" class="h-8 sm:h-10 w-auto object-contain drop-shadow-sm group-hover:scale-105 transition-transform duration-300">
                </a>
                <div class="hidden md:block border-l border-slate-900/15 pl-3.5 min-w-0">
                    <span class="block font-display text-[11px] font-extrabold uppercase tracking-[0.14em] text-[#0B1E5B]">
                        Portal Wajib Pajak
                    </span>
                    <span class="block text-xs font-semibold text-slate-600 truncate">
                        {{ $officeLocation }}
                    </span>
                </div>
            </div>

            <div class="flex items-center gap-1.5 sm:gap-2.5 relative z-10 shrink-0">
                <span id="wib-live-clock" class="hidden xl:inline-flex items-center gap-1.5 bg-[#0B1E5B] text-amber-300 font-mono text-[11px] font-extrabold px-3 py-2 rounded-xl border border-blue-400/30 shadow-sm shrink-0">
                    🕒 {{ $nowWib->format('d M Y, H:i:s') }} WIB
                </span>

                <button type="button" id="nav-btn-dashboard" onclick="switchDashboardPage('main')"
                    class="{{ $isArchivePage ? '' : 'hidden' }} inline-flex items-center gap-1.5 bg-gradient-to-r from-amber-300 via-yellow-300 to-amber-300 hover:from-amber-200 hover:to-yellow-200 text-slate-950 font-display text-[10px] sm:text-xs font-extrabold uppercase tracking-wider px-3 sm:px-4 py-2 rounded-xl border border-amber-400/70 shadow-[0_6px_16px_-4px_rgba(245,158,11,0.35),inset_0_1px_0_rgba(255,255,255,0.85)] hover:-translate-y-0.5 transition-all duration-200 cursor-pointer shrink-0">
                    <span>&larr;</span>
                    <span>Dashboard</span>
                </button>

                <button type="button" id="nav-btn-history" onclick="switchDashboardPage('history')"
                    class="{{ $isArchivePage ? 'hidden' : '' }} liquid-glass-pill inline-flex items-center gap-1.5 sm:gap-2 hover:bg-white text-slate-900 font-display text-[10px] sm:text-xs font-extrabold uppercase tracking-wider px-2.5 sm:px-4 py-2 rounded-xl hover:-translate-y-0.5 transition-all duration-200 cursor-pointer shrink-0">
                    <span>📜 Riwayat</span>
                    <span class="bg-[#0B1E5B] text-amber-300 px-1.5 sm:px-2 py-0.5 rounded-lg text-[10px] font-extrabold shadow-sm">{{ $historyClaims->count() }}</span>
                </button>

                <form action="{{ route('logout') }}" method="POST" class="shrink-0">
                    @csrf
                    <button type="submit"
                        class="inline-flex items-center gap-1 sm:gap-1.5 bg-gradient-to-b from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white font-display text-[10px] sm:text-xs font-extrabold uppercase tracking-wider px-2.5 sm:px-4 py-2 rounded-xl border border-red-400/40 shadow-[0_6px_16px_-3px_rgba(239,68,68,0.45),inset_0_1px_0_rgba(255,255,255,0.4)] hover:-translate-y-0.5 transition-all duration-200 cursor-pointer">
                        <span>Keluar</span>
                        <span class="hidden sm:inline">&rarr;</span>
                    </button>
                </form>
            </div>
        </header>
    </div>

    <!-- KONTEN UTAMA -->
    <main class="flex-grow max-w-6xl w-full mx-auto px-3.5 sm:px-6 py-5 sm:py-9">

        <!-- ==================== HALAMAN 1: DASHBOARD UTAMA ==================== -->
        <div id="page-dashboard-main" class="{{ $isArchivePage ? 'hidden' : '' }} space-y-8 sm:space-y-11">

            <!-- 0. KARTU IDENTITAS WAJIB PAJAK & KENDARAAN LENGKAP -->
            <section id="identitas-wajib-pajak" class="animate-section gpu-smooth">
                <div class="bg-gradient-to-br from-[#0B1E5B] via-[#102875] to-[#07133B] text-white rounded-3xl border border-blue-400/20 shadow-[0_22px_50px_-14px_rgba(11,30,91,0.42)] p-4 sm:p-7 relative overflow-hidden">
                    <div class="absolute -right-16 -bottom-16 w-64 h-64 bg-amber-300/15 rounded-full blur-3xl pointer-events-none"></div>
                    <div class="absolute -left-16 -top-16 w-56 h-56 bg-sky-400/15 rounded-full blur-3xl pointer-events-none"></div>

                    <div class="relative z-10 space-y-4 sm:space-y-5">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-white/15">
                            <div class="flex items-center gap-3 sm:gap-3.5 min-w-0">
                                <div class="w-11 h-11 sm:w-14 sm:h-14 rounded-2xl bg-gradient-to-r from-amber-300 via-yellow-300 to-amber-300 text-slate-950 shadow-[0_8px_20px_-4px_rgba(250,204,21,0.45)] flex items-center justify-center text-xl sm:text-2xl shrink-0">
                                    🚘
                                </div>
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-1.5 sm:gap-2 mb-1">
                                        <span class="inline-flex items-center gap-1 bg-emerald-400/20 text-emerald-300 font-display text-[9px] sm:text-[10px] font-extrabold uppercase tracking-[0.14em] px-2 sm:px-2.5 py-0.5 rounded-lg border border-emerald-400/35">
                                            ✓ Pajak Terverifikasi Lunas
                                        </span>
                                        <span class="font-mono text-[11px] sm:text-xs font-bold text-blue-200/85 truncate">
                                            {{ $officeLocation }}
                                        </span>
                                    </div>
                                    <h2 class="font-display text-lg sm:text-2xl font-extrabold tracking-tight text-white">
                                        Data Kendaraan & Wajib Pajak
                                    </h2>
                                </div>
                            </div>

                            <div class="inline-flex items-center gap-2 bg-white/12 backdrop-blur-md border border-white/20 rounded-xl px-3 sm:px-3.5 py-1.5 sm:py-2 self-start sm:self-auto shrink-0">
                                <span class="relative flex h-2 w-2">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-300 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-2 w-2 bg-amber-300"></span>
                                </span>
                                <span class="font-display text-[10px] sm:text-[11px] font-extrabold uppercase tracking-wider text-amber-300">
                                    Pass Reward Aktif
                                </span>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-3.5">
                            <div class="bg-gradient-to-r from-amber-300 via-yellow-300 to-amber-300 text-slate-950 shadow-[0_10px_24px_-6px_rgba(250,204,21,0.35)] rounded-2xl px-4 py-3 sm:py-3.5 min-w-0">
                                <span class="block font-display text-[10px] font-extrabold uppercase tracking-[0.14em] text-blue-950/75">
                                    Nomor Polisi (TNKB)
                                </span>
                                <span class="block font-mono text-base sm:text-xl font-extrabold tracking-wider mt-0.5 truncate">
                                    {{ $displayPlate }}
                                </span>
                            </div>

                            <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl px-4 py-3 sm:py-3.5 min-w-0">
                                <span class="block font-display text-[10px] font-extrabold uppercase tracking-[0.14em] text-amber-300">
                                    Nama Pemilik
                                </span>
                                <span class="block font-display text-sm sm:text-base font-extrabold text-white uppercase truncate mt-0.5" title="{{ $ownerName }}">
                                    {{ $ownerName }}
                                </span>
                            </div>

                            <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl px-4 py-3 sm:py-3.5 min-w-0">
                                <span class="block font-display text-[10px] font-extrabold uppercase tracking-[0.14em] text-amber-300">
                                    Merk / Tipe Kendaraan
                                </span>
                                <span class="block font-display text-sm sm:text-base font-extrabold text-white uppercase truncate mt-0.5" title="{{ $vehicleBrand }}">
                                    {{ $vehicleBrand }}
                                </span>
                            </div>

                            <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl px-4 py-3 sm:py-3.5 min-w-0">
                                <span class="block font-display text-[10px] font-extrabold uppercase tracking-[0.14em] text-blue-200/80">
                                    No. Rangka (5 Digit Akhir)
                                </span>
                                <span class="block font-mono text-sm sm:text-base font-extrabold text-white tracking-wider mt-0.5 truncate">
                                    {{ $chassisDisplay }}
                                </span>
                            </div>

                            <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl px-4 py-3 sm:py-3.5 min-w-0">
                                <span class="block font-display text-[10px] font-extrabold uppercase tracking-[0.14em] text-blue-200/80">
                                    Tanggal Bayar Pajak
                                </span>
                                <span class="block font-display text-sm sm:text-base font-extrabold text-white mt-0.5">
                                    {{ $taxPaidFormatted }}
                                </span>
                            </div>

                            <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl px-4 py-3 sm:py-3.5 min-w-0">
                                <span class="block font-display text-[10px] font-extrabold uppercase tracking-[0.14em] text-blue-200/80">
                                    Hak Klaim E-Voucher
                                </span>
                                <span class="block font-display text-sm sm:text-base font-extrabold text-emerald-300 mt-0.5">
                                    1x Klaim / Promo Aktif
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- 1. KATALOG VOUCHER TERSEDIA -->
            <section id="katalog-voucher" class="animate-section gpu-smooth">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-5 sm:mb-6">
                    <div class="min-w-0">
                        <div class="inline-flex items-center gap-2 bg-amber-100/90 border border-amber-300/80 text-amber-950 font-display text-[10px] font-extrabold uppercase tracking-[0.14em] px-3 py-1 rounded-lg mb-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                            <span>Reward Partner Pemalang</span>
                        </div>
                        <h1 class="font-display text-xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                            Katalog Voucher Apresiasi Pajak
                        </h1>
                        <p class="text-xs sm:text-sm text-slate-500 font-medium mt-1">
                            Voucher yang sudah dipakai otomatis dipindahkan ke <strong class="text-slate-800">📜 Riwayat</strong>. Batas klaim dihitung sejak voucher dikeluarkan.
                        </p>
                    </div>

                    <div class="inline-flex items-center gap-2 bg-gradient-to-b from-[#132E85] to-[#0B1E5B] text-amber-300 font-display text-xs font-extrabold px-3.5 sm:px-4 py-2 sm:py-2.5 rounded-xl border border-blue-400/30 shadow-[0_8px_20px_-6px_rgba(11,30,91,0.4)] self-start sm:self-auto shrink-0">
                        <span>🎁 {{ $availableList->count() }} Voucher Tersedia</span>
                    </div>
                </div>

                @if ($availableList->isEmpty())
                    <div class="bg-white/95 backdrop-blur-md rounded-3xl border border-slate-200/90 shadow-[0_16px_40px_-14px_rgba(11,30,91,0.10)] p-8 sm:p-10 text-center">
                        <p class="font-display text-lg sm:text-xl font-extrabold text-slate-900">
                            Belum Ada Promo Baru Saat Ini 🎉
                        </p>
                        <p class="text-xs sm:text-sm text-slate-500 font-medium mt-1">
                            Cek bagian <strong class="text-slate-800">E-Voucher Saya (Siap Pakai)</strong> di bawah atau buka menu <strong class="text-slate-800">📜 Riwayat</strong> di kanan atas.
                        </p>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-7">
                        @foreach ($availableList as $voucher)
                            @php
                                $alreadyClaimed = (bool) $voucher['has_claimed'];
                                $isClaimExpired = (bool) $voucher['is_claim_expired'];
                            @endphp

                            <div class="bg-white/95 backdrop-blur-md rounded-3xl border border-slate-200/90 shadow-[0_16px_40px_-14px_rgba(11,30,91,0.12)] hover:shadow-[0_22px_48px_-14px_rgba(11,30,91,0.20)] p-5 sm:p-6 flex flex-col justify-between transition-all duration-200 hover:-translate-y-1 min-w-0">
                                <div class="min-w-0">
                                    <div class="flex items-center justify-between gap-2 mb-3.5 sm:mb-4 min-w-0">
                                        <span class="bg-blue-50 text-[#0B1E5B] font-display text-[10px] sm:text-[11px] font-extrabold uppercase tracking-wider px-3 py-1.5 rounded-xl border border-blue-200/80 truncate">
                                            {{ $voucher['merchant_name'] }}
                                        </span>
                                        <span class="bg-amber-100 text-amber-950 font-display text-[11px] sm:text-xs font-extrabold uppercase px-3 py-1.5 rounded-xl border border-amber-300/80 shrink-0">
                                            {{ $voucher['discount_label'] }}
                                        </span>
                                    </div>

                                    <h3 class="font-display text-lg sm:text-2xl font-extrabold text-slate-900 tracking-tight leading-snug mb-1.5 break-words">
                                        {{ $voucher['title'] }}
                                    </h3>
                                    <p class="text-xs sm:text-sm text-slate-500 font-medium leading-relaxed mb-4 sm:mb-5 break-words">
                                        {{ $voucher['description'] }}
                                    </p>
                                </div>

                                <div>
                                    <div class="ticket-notch border-t border-dashed border-slate-200 my-4"></div>

                                    <div class="bg-slate-50/90 rounded-2xl p-3 sm:p-3.5 border border-slate-200/80 space-y-2 mb-4 sm:mb-5 text-[11px] sm:text-xs">
                                        <div class="flex flex-wrap justify-between items-center gap-1.5">
                                            <span class="text-slate-500 font-semibold">Sisa Waktu Klaim:</span>
                                            @if ($isClaimExpired)
                                                <span class="font-mono font-extrabold text-red-700 bg-red-50 border border-red-200 px-2.5 py-0.5 rounded-lg">
                                                    WAKTU HABIS
                                                </span>
                                            @else
                                                <span class="claim-countdown font-mono font-extrabold text-red-700 bg-red-50 border border-red-200 px-2.5 py-0.5 rounded-lg"
                                                      data-deadline="{{ $voucher['claim_deadline_iso'] }}">
                                                    Memuat...
                                                </span>
                                            @endif
                                        </div>
                                        <div class="flex flex-wrap justify-between items-center gap-1.5">
                                            <span class="text-slate-500 font-semibold">Masa Berlaku Pakai:</span>
                                            <span class="font-bold text-slate-900">Maks. {{ $voucher['max_use_days'] }} hari setelah klaim</span>
                                        </div>
                                        <div class="flex flex-wrap justify-between items-center gap-1.5">
                                            <span class="text-slate-500 font-semibold">Ketentuan Klaim:</span>
                                            <span class="font-display font-extrabold text-[#0B1E5B]">1 Nopol = 1x Klaim</span>
                                        </div>
                                    </div>

                                    @if ($alreadyClaimed)
                                        <button type="button" disabled class="w-full py-3 sm:py-3.5 px-4 rounded-xl border border-slate-200 bg-slate-100 text-slate-400 font-display text-xs sm:text-sm font-extrabold uppercase tracking-wider cursor-not-allowed">
                                            ✓ Sudah Kamu Klaim (1x / Nopol)
                                        </button>
                                    @elseif ($isClaimExpired)
                                        <button type="button" disabled class="w-full py-3 sm:py-3.5 px-4 rounded-xl border border-red-200 bg-red-50 text-red-500 font-display text-xs sm:text-sm font-extrabold uppercase tracking-wider cursor-not-allowed">
                                            ✕ Masa Klaim Berakhir
                                        </button>
                                    @else
                                        <form action="{{ route('taxpayer.claim', $voucher['id']) }}" method="POST">
                                            @csrf
                                            <button type="submit"
                                                class="w-full inline-flex items-center justify-center gap-2 bg-gradient-to-b from-[#132E85] to-[#0B1E5B] hover:from-[#193BB0] hover:to-[#0F2773] text-amber-300 hover:text-white font-display text-xs sm:text-sm font-extrabold uppercase tracking-wider py-3 sm:py-3.5 px-4 rounded-xl shadow-[0_10px_24px_-6px_rgba(11,30,91,0.42)] hover:-translate-y-0.5 transition-all duration-200 cursor-pointer">
                                                <span>🎟️ Klaim Voucher Ini</span>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            <!-- 2. E-VOUCHER SAYA (SIAP PAKAI / BELUM DIGUNAKAN) -->
            <section id="evoucher-siap-pakai" class="animate-section gpu-smooth">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-5 sm:mb-6">
                    <div class="min-w-0">
                        <div class="inline-flex items-center gap-2 bg-blue-50 border border-blue-200/80 text-[#0B1E5B] font-display text-[10px] font-extrabold uppercase tracking-[0.14em] px-3 py-1 rounded-lg mb-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                            <span>Pass Aktif Kamu</span>
                        </div>
                        <h2 class="font-display text-xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                            E-Voucher Saya (Siap Pakai)
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-500 font-medium mt-1">
                            Pilih metode penukaran di kasir merchant: <strong class="text-slate-800">Scan QR Code</strong> atau <strong class="text-slate-800">Input Kode Redeem</strong>.
                        </p>
                    </div>

                    <div class="inline-flex items-center gap-2 bg-gradient-to-r from-amber-300 via-yellow-300 to-amber-300 text-slate-950 font-display text-xs font-extrabold px-3.5 sm:px-4 py-2 sm:py-2.5 rounded-xl border border-amber-400/70 shadow-[0_8px_20px_-6px_rgba(245,158,11,0.35)] self-start sm:self-auto shrink-0">
                        <span>🎫 {{ $activeClaims->count() }} Voucher Siap Pakai</span>
                    </div>
                </div>

                @if ($activeClaims->isEmpty())
                    <div class="bg-white/90 backdrop-blur-md rounded-3xl border border-dashed border-slate-300 p-7 sm:p-8 text-center">
                        <p class="font-display text-base sm:text-lg font-extrabold text-slate-800">
                            Belum Ada E-Voucher Aktif yang Siap Dipakai
                        </p>
                        <p class="text-xs text-slate-500 font-medium mt-1">
                            Klaim voucher dari katalog di atas untuk memunculkan QR Code & Kode Redeem di sini.
                        </p>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-7">
                        @foreach ($activeClaims as $claim)
                            @php
                                $voucher = $claim->voucher;
                                $merchantName = $voucher->merchant->merchant_name ?? 'Mitra Samsat';
                                $deadlineRaw = $claim->use_deadline ?? $claim->expires_at ?? $claim->created_at;
                                $expiresAt = \Carbon\Carbon::parse($deadlineRaw)->setTimezone('Asia/Jakarta');
                                $claimedWib = \Carbon\Carbon::parse($claim->claimed_at ?? $claim->created_at)->setTimezone('Asia/Jakarta');
                            @endphp

                            <div class="bg-white/95 backdrop-blur-md rounded-3xl border border-slate-200/90 shadow-[0_16px_40px_-14px_rgba(11,30,91,0.12)] p-5 sm:p-6 flex flex-col justify-between min-w-0">
                                <div class="min-w-0">
                                    <div class="flex items-center justify-between gap-2 mb-3.5 sm:mb-4 min-w-0">
                                        <span class="bg-blue-50 text-[#0B1E5B] font-display text-[10px] sm:text-[11px] font-extrabold uppercase tracking-wider px-3 py-1.5 rounded-xl border border-blue-200/80 truncate">
                                            {{ $merchantName }}
                                        </span>
                                        <span class="bg-amber-100 text-amber-950 font-display text-[11px] sm:text-xs font-extrabold uppercase px-3 py-1.5 rounded-xl border border-amber-300/80 shrink-0">
                                            {{ $voucher->discount_label ?? 'PROMO' }}
                                        </span>
                                    </div>

                                    <h3 class="font-display text-lg sm:text-2xl font-extrabold text-slate-900 tracking-tight mb-1 break-words">
                                        {{ $voucher->title ?? 'Voucher Diskon' }}
                                    </h3>
                                    <p class="text-xs sm:text-sm text-slate-500 font-medium mb-4 break-words">
                                        {{ $voucher->description ?? '' }}
                                    </p>

                                    <div class="bg-emerald-50/90 border border-emerald-200 rounded-2xl px-3.5 sm:px-4 py-2.5 flex flex-wrap items-center justify-between gap-2 text-[11px] sm:text-xs font-bold text-emerald-900 mb-4">
                                        <span class="font-display uppercase tracking-wider text-[10px] sm:text-[11px]">✓ Status: Siap Digunakan</span>
                                        <span class="claim-countdown font-mono bg-white border border-emerald-300 px-2.5 py-0.5 rounded-lg text-emerald-900"
                                              data-deadline="{{ $expiresAt->toIso8601String() }}">
                                            Berlaku s/d {{ $expiresAt->format('d M Y, H:i') }}
                                        </span>
                                    </div>
                                </div>

                                <div>
                                    <div class="ticket-notch border-t border-dashed border-slate-200 my-4"></div>

                                    <div class="bg-slate-100/90 p-1.5 rounded-2xl border border-slate-200/90 grid grid-cols-2 gap-1.5 mb-4 sm:mb-5">
                                        <button type="button" onclick="switchRedeemMode({{ $claim->id }}, 'qr')" id="btn-qr-{{ $claim->id }}" class="py-2 px-2.5 sm:px-3 rounded-xl font-display text-[11px] sm:text-xs font-extrabold uppercase tracking-wider bg-[#0B1E5B] text-amber-300 shadow-sm transition-all cursor-pointer">
                                            📷 QR Code
                                        </button>
                                        <button type="button" onclick="switchRedeemMode({{ $claim->id }}, 'code')" id="btn-code-{{ $claim->id }}" class="py-2 px-2.5 sm:px-3 rounded-xl font-display text-[11px] sm:text-xs font-extrabold uppercase tracking-wider text-slate-600 hover:bg-white transition-all cursor-pointer">
                                            🔢 Kode Redeem
                                        </button>
                                    </div>

                                    <div id="panel-qr-{{ $claim->id }}" class="flex flex-col items-center justify-center py-2">
                                        <div class="bg-white p-3 sm:p-4 rounded-2xl border border-slate-200 shadow-[0_10px_24px_-8px_rgba(11,30,91,0.16)] mb-3">
                                            <div id="qrcode-{{ $claim->id }}" data-code="{{ $claim->redeem_code }}"></div>
                                        </div>
                                        <button type="button" onclick="openFullscreenQr('{{ $claim->redeem_code }}', '{{ addslashes($merchantName) }}', '{{ addslashes($voucher->title ?? '') }}')" class="text-xs font-extrabold text-[#0B1E5B] hover:underline cursor-pointer">
                                            🔍 Perbesar Layar Penuh
                                        </button>
                                    </div>

                                    <div id="panel-code-{{ $claim->id }}" class="hidden flex-col items-center justify-center py-5 sm:py-6">
                                        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">Tunjukkan Kode Ini ke Kasir</span>
                                        <div class="bg-gradient-to-r from-amber-300 via-yellow-300 to-amber-300 border border-amber-400/80 shadow-[0_10px_24px_-6px_rgba(245,158,11,0.38)] rounded-2xl px-4 sm:px-6 py-2.5 sm:py-3 font-mono text-lg sm:text-2xl font-extrabold tracking-widest text-slate-950 select-all break-all text-center">
                                            {{ $claim->redeem_code }}
                                        </div>
                                    </div>

                                    <p class="text-center text-[11px] font-medium text-slate-400 mt-3 sm:mt-4">
                                        Diklaim pada: <span class="font-mono font-bold text-slate-600">{{ $claimedWib->format('d M Y, H:i:s') }} WIB</span>
                                        <span class="live-elapsed text-blue-600 font-semibold" data-ts="{{ $claimedWib->toIso8601String() }}"></span>
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

        </div>

        <!-- ==================== HALAMAN 2: PAGE TERPISAH ARSIP RIWAYAT VOUCHER ==================== -->
        <div id="page-dashboard-history" class="{{ $isArchivePage ? '' : 'hidden' }} animate-section gpu-smooth">
            <div class="mb-5 sm:mb-6">
                <button type="button" onclick="switchDashboardPage('main')" class="inline-flex items-center gap-2 text-xs font-display font-extrabold uppercase tracking-wider text-[#0B1E5B] hover:text-blue-700 mb-3 sm:mb-4 cursor-pointer">
                    <span>&larr;</span>
                    <span>Kembali ke Katalog & E-Voucher Aktif</span>
                </button>

                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
                    <div>
                        <div class="inline-flex items-center gap-2 bg-slate-900 text-amber-300 font-display text-[10px] font-extrabold uppercase tracking-[0.14em] px-3 py-1 rounded-lg mb-2">
                            <span>Arsip Penggunaan • Real-Time WIB</span>
                        </div>
                        <h1 class="font-display text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                            Daftar Riwayat Voucher
                        </h1>
                        <p class="text-xs sm:text-sm text-slate-500 font-medium mt-1">
                            Arsip voucher yang sudah berhasil ditukarkan di kasir merchant atau telah melewati masa berlaku.
                        </p>
                    </div>

                    <span class="inline-flex items-center gap-1.5 bg-white text-slate-900 font-display text-xs font-extrabold px-4 py-2.5 rounded-xl border border-slate-200/90 shadow-sm self-start sm:self-auto shrink-0">
                        📜 Total Riwayat: {{ $historyClaims->count() }}
                    </span>
                </div>
            </div>

            @if ($historyClaims->isEmpty())
                <div class="bg-white/95 backdrop-blur-md rounded-3xl border border-slate-200/90 shadow-[0_16px_40px_-14px_rgba(11,30,91,0.10)] p-8 sm:p-12 text-center">
                    <p class="font-display text-lg sm:text-xl font-extrabold text-slate-900">
                        Belum Ada Arsip Riwayat Voucher 📜
                    </p>
                    <p class="text-xs sm:text-sm text-slate-500 font-medium mt-1 mb-5">
                        Setelah kamu menukarkan E-Voucher di kasir merchant, catatannya akan tersimpan di halaman ini.
                    </p>
                    <button type="button" onclick="switchDashboardPage('main')" class="inline-flex items-center gap-2 bg-gradient-to-b from-[#132E85] to-[#0B1E5B] text-amber-300 font-display text-xs font-extrabold uppercase tracking-wider px-5 py-3 rounded-xl shadow-[0_10px_24px_-6px_rgba(11,30,91,0.42)] cursor-pointer">
                        <span>🎟️ Lihat Katalog Voucher</span>
                    </button>
                </div>
            @else
                <div class="bg-white/95 backdrop-blur-md rounded-3xl border border-slate-200/90 shadow-[0_16px_40px_-14px_rgba(11,30,91,0.10)] overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[640px] text-left border-collapse">
                            <thead>
                                <tr class="bg-gradient-to-r from-[#0B1E5B] to-[#132E85] text-amber-300 font-display text-[11px] uppercase tracking-wider">
                                    <th class="py-3.5 sm:py-4 px-4 sm:px-5">Merchant</th>
                                    <th class="py-3.5 sm:py-4 px-4 sm:px-5">Promo & Diskon</th>
                                    <th class="py-3.5 sm:py-4 px-4 sm:px-5">Kode Redeem</th>
                                    <th class="py-3.5 sm:py-4 px-4 sm:px-5">Waktu Klaim</th>
                                    <th class="py-3.5 sm:py-4 px-4 sm:px-5">Status & Waktu Pakai</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200/80 text-xs sm:text-sm bg-white">
                                @foreach ($historyClaims as $history)
                                    @php
                                        $v = $history->voucher;
                                        $mName = $v->merchant->merchant_name ?? 'Mitra Samsat';
                                        $st = strtolower((string) ($history->status ?? ''));
                                        $isUsed = ($st === 'used' || !empty($history->used_at));

                                        $claimedRaw = $history->claimed_at ?? $history->created_at;
                                        $claimedWib = $claimedRaw ? \Carbon\Carbon::parse($claimedRaw)->setTimezone('Asia/Jakarta') : null;

                                        $usedRaw = $history->used_at ?? ($isUsed ? $history->updated_at : null);
                                        $usedWib = $usedRaw ? \Carbon\Carbon::parse($usedRaw)->setTimezone('Asia/Jakarta') : null;
                                    @endphp
                                    <tr class="hover:bg-slate-50/90 transition-colors">
                                        <td class="py-3.5 sm:py-4 px-4 sm:px-5 font-display font-extrabold text-slate-900">
                                            {{ $mName }}
                                        </td>
                                        <td class="py-3.5 sm:py-4 px-4 sm:px-5">
                                            <span class="font-bold text-slate-900 block">{{ $v->title ?? 'Voucher Diskon' }}</span>
                                            <span class="inline-block mt-1 bg-amber-100 text-amber-950 font-display text-[10px] font-extrabold uppercase px-2.5 py-0.5 rounded-lg border border-amber-300/80">
                                                {{ $v->discount_label ?? 'PROMO' }}
                                            </span>
                                        </td>
                                        <td class="py-3.5 sm:py-4 px-4 sm:px-5 font-mono text-xs font-extrabold text-[#0B1E5B]">
                                            {{ $history->redeem_code }}
                                        </td>
                                        <td class="py-3.5 sm:py-4 px-4 sm:px-5 text-xs font-medium text-slate-600">
                                            @if ($claimedWib)
                                                <span class="block font-mono font-bold text-slate-800">{{ $claimedWib->format('d M Y, H:i:s') }} WIB</span>
                                                <span class="live-elapsed block text-[10px] font-semibold text-blue-600 mt-0.5" data-ts="{{ $claimedWib->toIso8601String() }}"></span>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="py-3.5 sm:py-4 px-4 sm:px-5">
                                            @if ($isUsed)
                                                <span class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-800 border border-emerald-300 font-display text-[11px] font-extrabold px-2.5 py-1 rounded-lg">
                                                    ✓ Sudah Digunakan
                                                </span>
                                                @if ($usedWib)
                                                    <span class="block font-mono text-[11px] font-bold text-emerald-700 mt-1">
                                                        {{ $usedWib->format('d M Y, H:i:s') }} WIB
                                                    </span>
                                                    <span class="live-elapsed block text-[10px] font-semibold text-emerald-600" data-ts="{{ $usedWib->toIso8601String() }}"></span>
                                                @endif
                                            @else
                                                <span class="inline-flex items-center gap-1 bg-red-50 text-red-800 border border-red-300 font-display text-[11px] font-extrabold px-2.5 py-1 rounded-lg">
                                                    ✕ Kedaluwarsa
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>

    </main>

    <!-- Footer -->
    <footer class="py-5 sm:py-6 px-4 sm:px-6 bg-white/85 backdrop-blur-md border-t border-slate-200/80 text-center text-xs font-medium text-slate-500 mt-8 sm:mt-10">
        &copy; {{ date('Y') }} <span class="font-display font-extrabold text-[#0B1E5B]">V-PASS</span> — Voucher Pajak Apresiasi Samsat • UPPD Kabupaten Pemalang.
    </footer>

    <!-- Modal Perbesar QR Layar Penuh -->
    <div id="qr-fullscreen-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-3 sm:p-4 bg-[#081542]/80 backdrop-blur-md overflow-y-auto" onclick="closeFullscreenQr()">
        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-[0_28px_60px_-15px_rgba(2,6,23,0.65),0_0_0_3px_rgba(250,204,21,0.85)] p-5 sm:p-7 max-w-sm w-full text-center my-auto max-h-[90dvh] overflow-y-auto" onclick="event.stopPropagation()">
            <span id="modal-qr-merchant" class="inline-block bg-blue-50 text-[#0B1E5B] font-display text-xs font-extrabold uppercase px-3.5 py-1 rounded-xl border border-blue-200/80 mb-2"></span>
            <h4 id="modal-qr-title" class="font-display text-base sm:text-lg font-extrabold text-slate-900 mb-4 break-words"></h4>
            <div class="bg-white p-3 sm:p-4 rounded-2xl border border-slate-200 shadow-inner inline-block mb-3">
                <div id="modal-qr-canvas"></div>
            </div>
            <p id="modal-qr-code-text" class="font-mono text-base sm:text-lg font-extrabold tracking-widest text-slate-900 mb-5 break-all"></p>
            <button type="button" onclick="closeFullscreenQr()" class="w-full py-3 rounded-xl bg-gradient-to-b from-[#132E85] to-[#0B1E5B] text-amber-300 font-display text-xs font-extrabold uppercase tracking-wider shadow-[0_10px_24px_-6px_rgba(11,30,91,0.42)] cursor-pointer">
                Tutup
            </button>
        </div>
    </div>

    <script>
        function switchDashboardPage(target) {
            const mainPage = document.getElementById('page-dashboard-main');
            const historyPage = document.getElementById('page-dashboard-history');
            const btnDashboard = document.getElementById('nav-btn-dashboard');
            const btnHistory = document.getElementById('nav-btn-history');

            const url = new URL(window.location);

            if (target === 'history') {
                mainPage.classList.add('hidden');
                historyPage.classList.remove('hidden');
                btnHistory.classList.add('hidden');
                btnDashboard.classList.remove('hidden');
                url.searchParams.set('page', 'riwayat');
            } else {
                historyPage.classList.add('hidden');
                mainPage.classList.remove('hidden');
                btnDashboard.classList.add('hidden');
                btnHistory.classList.remove('hidden');
                url.searchParams.delete('page');
            }

            window.history.pushState({}, '', url);
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        window.addEventListener('popstate', function () {
            const params = new URLSearchParams(window.location.search);
            switchDashboardPage(params.get('page') === 'riwayat' ? 'history' : 'main');
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeFullscreenQr();
            }
        });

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

        function updateAllCountdowns() {
            const now = Date.now();
            const nowDate = new Date(now);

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
                clockEl.textContent = '🕒 ' + formatter.format(nowDate).replace(/\./g, ':') + ' WIB';
            }

            document.querySelectorAll('.claim-countdown').forEach(function (el) {
                const deadlineStr = el.getAttribute('data-deadline');
                if (!deadlineStr) return;

                const deadline = new Date(deadlineStr).getTime();
                if (Number.isNaN(deadline)) return;

                const diff = deadline - now;

                if (diff <= 0) {
                    el.textContent = 'WAKTU HABIS';
                    return;
                }

                const days = Math.floor(diff / (1000 * 60 * 60 * 24));
                const hours = Math.floor((diff / (1000 * 60 * 60)) % 24);
                const minutes = Math.floor((diff / (1000 * 60)) % 60);
                const seconds = Math.floor((diff / 1000) % 60);

                const pad = (n) => String(n).padStart(2, '0');
                el.textContent = `⏳ ${days}h ${pad(hours)}j ${pad(minutes)}m ${pad(seconds)}d`;
            });

            document.querySelectorAll('.live-elapsed').forEach(function (el) {
                const ts = el.getAttribute('data-ts');
                if (!ts) return;
                const parsed = Date.parse(ts);
                if (Number.isNaN(parsed)) return;
                const diffSec = Math.max(0, Math.floor((now - parsed) / 1000));
                el.textContent = '(' + formatElapsed(diffSec) + ')';
            });
        }

        document.addEventListener('DOMContentLoaded', function () {
            updateAllCountdowns();
            setInterval(updateAllCountdowns, 1000);

            const qrSize = window.innerWidth < 640 ? 132 : 148;
            document.querySelectorAll('[id^="qrcode-"]').forEach(function (el) {
                const code = el.getAttribute('data-code');
                if (code && typeof QRCode !== 'undefined') {
                    new QRCode(el, {
                        text: code,
                        width: qrSize,
                        height: qrSize,
                        colorDark: "#0f172a",
                        colorLight: "#ffffff",
                        correctLevel: QRCode.CorrectLevel.H
                    });
                }
            });

            @if (session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: @json(session('success')),
                    confirmButtonColor: '#0B1E5B'
                });
            @endif

            @if (session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Oops!',
                    text: @json(session('error')),
                    confirmButtonColor: '#0B1E5B'
                });
            @endif
        });

        function switchRedeemMode(id, mode) {
            const btnQr = document.getElementById('btn-qr-' + id);
            const btnCode = document.getElementById('btn-code-' + id);
            const panelQr = document.getElementById('panel-qr-' + id);
            const panelCode = document.getElementById('panel-code-' + id);

            if (mode === 'qr') {
                btnQr.classList.add('bg-[#0B1E5B]', 'text-amber-300', 'shadow-sm');
                btnQr.classList.remove('text-slate-600');
                btnCode.classList.remove('bg-[#0B1E5B]', 'text-amber-300', 'shadow-sm');
                btnCode.classList.add('text-slate-600');

                panelQr.classList.remove('hidden');
                panelQr.classList.add('flex');
                panelCode.classList.add('hidden');
                panelCode.classList.remove('flex');
            } else {
                btnCode.classList.add('bg-[#0B1E5B]', 'text-amber-300', 'shadow-sm');
                btnCode.classList.remove('text-slate-600');
                btnQr.classList.remove('bg-[#0B1E5B]', 'text-amber-300', 'shadow-sm');
                btnQr.classList.add('text-slate-600');

                panelCode.classList.remove('hidden');
                panelCode.classList.add('flex');
                panelQr.classList.add('hidden');
                panelQr.classList.remove('flex');
            }
        }

        function openFullscreenQr(code, merchant, title) {
            const modal = document.getElementById('qr-fullscreen-modal');
            const canvas = document.getElementById('modal-qr-canvas');
            const modalQrSize = window.innerWidth < 640 ? 185 : 220;

            document.getElementById('modal-qr-merchant').innerText = merchant;
            document.getElementById('modal-qr-title').innerText = title;
            document.getElementById('modal-qr-code-text').innerText = code;

            canvas.innerHTML = '';
            new QRCode(canvas, {
                text: code,
                width: modalQrSize,
                height: modalQrSize,
                colorDark: "#0f172a",
                colorLight: "#ffffff",
                correctLevel: QRCode.CorrectLevel.H
            });

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeFullscreenQr() {
            const modal = document.getElementById('qr-fullscreen-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
</body>
</html>