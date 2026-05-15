<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureStoreIsActive
{
    public function handle($request, Closure $next)
    {
        $seller = auth()->guard('seller')->user();

        if (!$seller || !$seller->store || !$seller->store->is_active) {
            return redirect()->route('seller.dashboard')->with('error', 'متجرك غير مفعل حالياً.');
        }

        return $next($request);
    }
}
