<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class VerifyIdentity
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // إذا كان المستخدم مسجل الدخول
        if (Auth::check()) {
            // استثناء مسارات التحقق
            if ($this->shouldExclude($request)) {
                return $next($request);
            }

            // التحقق من جلسة الهوية
            $identityVerified = $request->session()->get('identity_verified_session');
            $verifiedAt = $request->session()->get('identity_verified_at');

            // إذا لم يتم التحقق بعد
            if (!$identityVerified) {
                return $this->redirectToVerification($request);
            }

            // التحقق من انتهاء الجلسة (ساعة واحدة)
            if ($verifiedAt && now()->diffInMinutes($verifiedAt) > 60) {
                $this->clearSession($request);
                return $this->redirectToVerification($request)
                    ->with('info', 'Your verification session has expired. Please verify again.');
            }
        }

        return $next($request);
    }

    /**
     * Check if the request should be excluded from verification
     */
    private function shouldExclude(Request $request): bool
    {
        $path = $request->path();
        
        // استثناء مسارات التحقق من الهوية
        if (str_starts_with($path, 'verify-identity') ||
            str_starts_with($path, 'verify-human')) {
            return true;
        }

        // استثناء مسارات المصادقة
        $authPaths = ['login', 'register', 'password', 'logout', 'email/verify'];
        foreach ($authPaths as $authPath) {
            if (str_starts_with($path, $authPath)) {
                return true;
            }
        }

        // استثناء مسارات عامة
        $publicPaths = ['terms', 'health', 'status', 'locale'];
        foreach ($publicPaths as $publicPath) {
            if (str_starts_with($path, $publicPath)) {
                return true;
            }
        }

        // استثناء صفحة الترحيب
        if ($path === '' || $path === '/') {
            return true;
        }

        return false;
    }

    /**
     * Redirect to identity verification page
     */
    private function redirectToVerification(Request $request)
    {
        // حفظ URL الحالي للعودة إليه بعد التحقق
        if (!$this->isVerificationPage($request)) {
            $request->session()->put('identity_redirect_intended', $request->fullUrl());
        }
        
        // توجيه إلى صفحة التحقق من الهوية
        return redirect()->route('verify.identity.show');
    }

    /**
     * Check if current request is verification page
     */
    private function isVerificationPage(Request $request): bool
    {
        return $request->fullUrl() === route('verify.identity.show') ||
               $request->fullUrl() === route('verify.human');
    }

    /**
     * Clear verification session
     */
    private function clearSession(Request $request): void
    {
        $request->session()->forget('identity_verified_session');
        $request->session()->forget('identity_verified_at');
        $request->session()->forget('identity_redirect_intended');
    }
}
