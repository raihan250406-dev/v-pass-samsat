<?php

namespace App\Http\Controllers;

use App\Models\Voucher;
use App\Models\VoucherClaim;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class TaxpayerController extends Controller
{
    public function dashboard()
    {
        $taxpayer = Auth::guard('taxpayer')->user();
        $nowWib = now('Asia/Jakarta');

        $vouchers = Voucher::where('status', 'approved')
            ->with('merchant')
            ->latest()
            ->get();

        $allClaims = VoucherClaim::where('taxpayer_id', $taxpayer->id)
            ->with('voucher.merchant')
            ->latest()
            ->get();

        $usedVoucherIds = $allClaims->filter(function ($claim) {
            return $claim->status === 'used' || !empty($claim->used_at);
        })->pluck('voucher_id')->flip();

        $activeClaimsByVoucher = $allClaims->filter(function ($claim) use ($nowWib) {
            $isUsed = ($claim->status === 'used' || !empty($claim->used_at));
            if ($isUsed) {
                return false;
            }
            $deadlineRaw = $claim->use_deadline ?? $claim->expires_at ?? null;
            if ($deadlineRaw && $nowWib->greaterThan(Carbon::parse($deadlineRaw)->setTimezone('Asia/Jakarta'))) {
                $claim->status = 'expired';
                $claim->save();
                return false;
            }
            return true;
        })->keyBy('voucher_id');

        $availableVouchersModel = $vouchers->reject(function ($voucher) use ($usedVoucherIds) {
            return $usedVoucherIds->has($voucher->id);
        })->values();

        $processedVouchers = $availableVouchersModel->map(function ($voucher) use ($activeClaimsByVoucher, $nowWib) {
            $hasActiveClaim = $activeClaimsByVoucher->has($voucher->id);
            $claimData = $hasActiveClaim ? $activeClaimsByVoucher->get($voucher->id) : null;

            $issuedAtRaw = $voucher->approved_at ?? $voucher->updated_at ?? $voucher->created_at;
            $issuedDateWib = $issuedAtRaw
                ? Carbon::parse($issuedAtRaw)->setTimezone('Asia/Jakarta')
                : $nowWib->copy();

            $claimDays = max(1, (int) ($voucher->max_claim_days ?? 7));
            $claimDeadlineWib = $issuedDateWib->copy()->addDays($claimDays)->endOfDay();

            $isClaimExpired = $nowWib->greaterThan($claimDeadlineWib);
            $canClaim = !$isClaimExpired && !$hasActiveClaim && ($voucher->claimed_count < $voucher->quota);
            $daysLeftToClaim = max(0, (int) ceil($nowWib->floatDiffInDays($claimDeadlineWib, false)));

            $daysLeftToUse = 0;
            if ($claimData && $claimData->status === 'claimed' && !empty($claimData->use_deadline)) {
                $useDeadlineWib = Carbon::parse($claimData->use_deadline)->setTimezone('Asia/Jakarta');
                $daysLeftToUse = max(0, (int) ceil($nowWib->floatDiffInDays($useDeadlineWib, false)));
            }

            return [
                'id' => $voucher->id,
                'title' => $voucher->title,
                'discount_label' => $voucher->discount_label,
                'merchant_name' => $voucher->merchant->merchant_name ?? 'Mitra Samsat',
                'description' => $voucher->description,
                'quota_left' => max(0, $voucher->quota - $voucher->claimed_count),
                'max_claim_days' => $claimDays,
                'max_use_days' => (int) ($voucher->max_use_days ?? 7),
                'created_at' => $voucher->created_at,
                'approved_at' => $issuedDateWib->toIso8601String(),
                'claim_deadline_iso' => $claimDeadlineWib->toIso8601String(),
                'is_claim_expired' => $isClaimExpired,
                'has_claimed' => $hasActiveClaim,
                'claim_data' => $claimData,
                'can_claim' => $canClaim,
                'days_left_to_claim' => $daysLeftToClaim,
                'days_left_to_use' => $daysLeftToUse,
            ];
        });

        return view('taxpayer.dashboard', compact('taxpayer', 'processedVouchers', 'allClaims'));
    }

    public function claimVoucher($id)
    {
        $taxpayer = Auth::guard('taxpayer')->user();
        $nowWib = now('Asia/Jakarta');
        $voucher = Voucher::findOrFail($id);

        if ($voucher->status !== 'approved' || $voucher->claimed_count >= $voucher->quota) {
            return back()->with('error', 'Voucher tidak dapat diklaim atau kuota sudah habis.');
        }

        $issuedAtRaw = $voucher->approved_at ?? $voucher->updated_at ?? $voucher->created_at;
        $issuedDateWib = $issuedAtRaw
            ? Carbon::parse($issuedAtRaw)->setTimezone('Asia/Jakarta')
            : $nowWib->copy();

        $claimDays = max(1, (int) ($voucher->max_claim_days ?? 7));
        $claimDeadlineWib = $issuedDateWib->copy()->addDays($claimDays)->endOfDay();

        if ($nowWib->greaterThan($claimDeadlineWib)) {
            return back()->with('error', 'Batas waktu klaim voucher ini telah habis (maks. ' . $claimDays . ' hari sejak voucher dikeluarkan).');
        }

        $alreadyClaimed = VoucherClaim::where('taxpayer_id', $taxpayer->id)
            ->where('voucher_id', $voucher->id)
            ->exists();

        if ($alreadyClaimed) {
            return back()->with('error', 'Anda sudah mengklaim voucher ini sebelumnya.');
        }

        do {
            $redeemCode = 'VP-' . strtoupper(Str::random(6));
        } while (VoucherClaim::where('redeem_code', $redeemCode)->exists());

        $maxUseDays = max(1, (int) ($voucher->max_use_days ?? 7));

        VoucherClaim::create([
            'taxpayer_id' => $taxpayer->id,
            'voucher_id' => $voucher->id,
            'redeem_code' => $redeemCode,
            'status' => 'claimed',
            'claimed_at' => $nowWib,
            'use_deadline' => $nowWib->copy()->addDays($maxUseDays)->endOfDay(),
        ]);

        $voucher->increment('claimed_count');

        return redirect()->route('taxpayer.dashboard')->with('success', 'Voucher berhasil diklaim!');
    }
}