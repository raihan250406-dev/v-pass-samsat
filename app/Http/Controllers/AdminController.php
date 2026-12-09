<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Taxpayer;
use App\Models\Voucher;
use App\Models\VoucherClaim;

class AdminController extends Controller
{
    public function dashboard()
    {
        $merchants = User::where('role', 'merchant')->latest()->get();
        $vouchers = Voucher::with('merchant')->latest()->get();
        $taxpayers = Taxpayer::latest()->get();
        $claims = VoucherClaim::with(['taxpayer', 'voucher.merchant'])->latest('claimed_at')->get();

        $stats = [
            'total_merchants' => $merchants->count(),
            'pending_vouchers' => $vouchers->where('status', 'pending')->count(),
            'total_taxpayers' => $taxpayers->count(),
            'total_claims' => $claims->count(),
            'used_claims' => $claims->where('status', 'used')->count(),
        ];

        return view('admin.dashboard', compact('merchants', 'vouchers', 'taxpayers', 'claims', 'stats'));
    }

    // --- APPROVAL VOUCHER MERCHANT ---
    public function approveVoucher($id)
    {
        $voucher = Voucher::findOrFail($id);
        $voucher->update(['status' => 'approved']);
        return back()->with('success', "Voucher '{$voucher->title}' berhasil disetujui dan kini tampil di portal Wajib Pajak!");
    }

    public function rejectVoucher($id)
    {
        $voucher = Voucher::findOrFail($id);
        $voucher->update(['status' => 'rejected']);
        return back()->with('success', "Voucher '{$voucher->title}' telah ditolak.");
    }

    public function deleteVoucher($id)
    {
        Voucher::findOrFail($id)->delete();
        return back()->with('success', 'Data voucher berhasil dihapus.');
    }

    // --- KELOLA AKUN MERCHANT ---
    public function storeMerchant(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'merchant_name' => 'required|string|max:120',
            'merchant_address' => 'nullable|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'name' => $request->name,
            'merchant_name' => $request->merchant_name,
            'merchant_address' => $request->merchant_address,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'merchant',
            'is_active' => true,
        ]);

        return back()->with('success', "Akun Merchant '{$request->merchant_name}' berhasil dibuat!");
    }

    public function toggleMerchant($id)
    {
        $merchant = User::where('role', 'merchant')->findOrFail($id);
        $merchant->update(['is_active' => !$merchant->is_active]);
        $statusText = $merchant->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Akun Merchant '{$merchant->merchant_name}' berhasil {$statusText}.");
    }

    public function deleteMerchant($id)
    {
        User::where('role', 'merchant')->findOrFail($id)->delete();
        return back()->with('success', 'Akun Merchant berhasil dihapus.');
    }

    // --- KELOLA DATA WAJIB PAJAK ---
    public function storeTaxpayer(Request $request)
    {
        $request->validate([
            'nopol' => 'required|string|max:15',
            'chassis_last_5' => 'required|string|size:5',
            'owner_name' => 'nullable|string|max:100',
            'tax_paid_date' => 'required|date',
        ]);

        $nopolFormatted = strtoupper(trim($request->nopol));

        Taxpayer::updateOrCreate(
            ['nopol' => $nopolFormatted],
            [
                'chassis_last_5' => strtoupper($request->chassis_last_5),
                'owner_name' => $request->owner_name,
                'tax_paid_date' => $request->tax_paid_date,
            ]
        );

        return back()->with('success', "Data Wajib Pajak Nopol {$nopolFormatted} berhasil disimpan!");
    }

    public function deleteTaxpayer($id)
    {
        Taxpayer::findOrFail($id)->delete();
        return back()->with('success', 'Data Wajib Pajak berhasil dihapus.');
    }
}