<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    protected function redirectTo(Request $request): ?string
    {
        if (! $request->expectsJson()) {
            // Jika mengakses halaman Wajib Pajak tanpa login
            if ($request->is('wajib-pajak/*')) {
                return route('login.taxpayer');
            }

            // Jika mengakses halaman Merchant atau Admin tanpa login
            if ($request->is('merchant/*') || $request->is('admin/*')) {
                return route('login.user');
            }

            // Default kembali ke halaman pilih role
            return route('home');
        }

        return null;
    }
}