<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Response;

class VerifyCloudflare
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // استثناء صفحة التحقق البشري نفسها
        if (Route::currentRouteName() === 'verify.human' || 
            Route::currentRouteName() === 'verify.human.process' ||
            Route::currentRouteName() === 'verify.human.reset') {
            return $next($request);
        }
        
        // استثناء الصفحة الرئيسية
        if (Route::currentRouteName() === 'welcome') {
            return $next($request);
        }
        
        // استثناء صفحات الحالة والصحة
        if (in_array(Route::currentRouteName(), ['health', 'status'])) {
            return $next($request);
        }
        
        // إذا كان التحقق البشري مكتملاً، اتركه يمر
        if ($request->session()->get('cloudflare_verified')) {
            // التحقق من انتهاء صلاحية الجلسة (24 ساعة)
            $verifiedAt = $request->session()->get('cloudflare_verified_at');
            if ($verifiedAt && now()->diffInHours($verifiedAt) > 24) {
                // انتهت صلاحية الجلسة (24 ساعة)
                $request->session()->forget('cloudflare_verified');
                $request->session()->forget('cloudflare_verified_at');
                
                return redirect()->route('verify.human')
                    ->with('info', 'Your human verification has expired. Please verify again.');
            }
            
            return $next($request);
        }

        // توجيه جميع الطلبات الأخرى إلى صفحة التحقق البشري
        return redirect()->route('verify.human');
    }
}
