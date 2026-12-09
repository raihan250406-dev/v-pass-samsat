<?php

namespace App\Http\Controllers;

use App\Exports\MerchantClaimsExport;
use App\Models\Voucher;
use App\Models\VoucherClaim;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class MerchantController extends Controller
{
    public function dashboard()
    {
        $merchant = Auth::user();

        $vouchers = Voucher::where('merchant_id', $merchant->id)
            ->latest()
            ->get();

        $claims = VoucherClaim::whereHas('voucher', function ($q) use ($merchant) {
            $q->where('merchant_id', $merchant->id);
        })
            ->with(['taxpayer', 'voucher'])
            ->latest('claimed_at')
            ->get();

        return view('merchant.dashboard', compact('merchant', 'vouchers', 'claims'));
    }

    public function redeemVoucher(Request $request)
    {
        $request->validate([
            'redeem_code' => 'required|string',
        ]);

        $merchant = Auth::user();
        $code = strtoupper(trim($request->redeem_code));

        $claim = VoucherClaim::where('redeem_code', $code)
            ->with(['taxpayer', 'voucher'])
            ->first();

        if (!$claim) {
            return back()->with('error', "Kode redeem '{$code}' tidak ditemukan di sistem!");
        }

        if ($claim->voucher->merchant_id !== $merchant->id) {
            return back()->with('error', "Kode '{$code}' bukan milik merchant Anda (Milik: {$claim->voucher->merchant->merchant_name}).");
        }

        if ($claim->status === 'used' || !empty($claim->used_at)) {
            $usedTime = $claim->used_at
                ? Carbon::parse($claim->used_at)->setTimezone('Asia/Jakarta')->format('d M Y, H:i')
                : '-';
            return back()->with('error', "GAGAL! Voucher milik Nopol {$claim->taxpayer->nopol} SUDAH DIGUNAKAN pada {$usedTime} WIB.");
        }

        $deadlineRaw = $claim->use_deadline ?? $claim->expires_at ?? null;
        if ($claim->status === 'expired' || ($deadlineRaw && Carbon::now('Asia/Jakarta')->greaterThan(Carbon::parse($deadlineRaw)->setTimezone('Asia/Jakarta')))) {
            $claim->update(['status' => 'expired']);
            return back()->with('error', "GAGAL! Voucher milik Nopol {$claim->taxpayer->nopol} sudah KEDALUWARSA.");
        }

        $claim->update([
            'status' => 'used',
            'used_at' => Carbon::now('Asia/Jakarta'),
        ]);

        return back()->with('success', "BERHASIL! Voucher '{$claim->voucher->title}' ({$claim->voucher->discount_label}) untuk Nopol {$claim->taxpayer->nopol} telah diverifikasi & digunakan!");
    }

    public function storeVoucher(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:120',
            'discount_label' => 'required|string|max:50',
            'description' => 'nullable|string|max:500',
            'quota' => 'required|integer|min:1|max:10000',
            'max_claim_days' => 'required|integer|min:1|max:30',
            'max_use_days' => 'required|integer|min:1|max:30',
        ]);

        $nowWib = Carbon::now('Asia/Jakarta');

        Voucher::create([
            'merchant_id' => Auth::id(),
            'title' => $request->title,
            'discount_label' => $request->discount_label,
            'description' => $request->description,
            'quota' => $request->quota,
            'max_claim_days' => $request->max_claim_days,
            'max_use_days' => $request->max_use_days,
            'valid_until' => $nowWib->copy()->addDays(60),
            'status' => 'pending',
        ]);

        return back()->with('success', 'Pengajuan voucher berhasil dikirim! Menunggu persetujuan (Approval) Admin Samsat.');
    }

    public function exportExcel()
    {
        $merchant = Auth::user();
        $cleanMerchantName = preg_replace('/[^A-Za-z0-9\-]+/', '-', $merchant->merchant_name ?? 'Merchant');
        $cleanMerchantName = trim($cleanMerchantName, '-') ?: 'Merchant';
        $fileName = 'Laporan-Klaim-VPASS-' . $cleanMerchantName . '-' . Carbon::now('Asia/Jakarta')->format('Ymd-His') . '.xlsx';

        return Excel::download(new MerchantClaimsExport($merchant->id), $fileName);
    }
}