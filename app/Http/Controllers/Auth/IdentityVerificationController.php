<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class IdentityVerificationController extends Controller
{
    /**
     * Show the identity verification page.
     *
     * @return \Illuminate\View\View
     */
    public function show()
    {
        // إذا كان المستخدم قد أكمل التحقق بالفعل، قم بتوجيهه إلى الصفحة الرئيسية
        if (Session::get('identity_verified')) {
            return redirect()->route('home');
        }

        return view('auth.verify');
    }

    /**
     * Handle identity verification confirmation.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function confirm(Request $request)
    {
        $request->validate([
            'verification_code' => 'sometimes|string|min:6|max:6',
        ]);

        // هنا يمكنك إضافة منطق التحقق الإضافي مثل:
        // 1. التحقق من كود عبر البريد الإلكتروني
        // 2. التحقق عبر SMS
        // 3. أسئلة أمان
        // 4. إعادة إدخال كلمة المرور
        
        // في الوقت الحالي، سنقوم ببساطة بوضع علامة أن التحقق مكتمل
        Session::put('identity_verified', true);
        
        // تخزين وقت التحقق (اختياري)
        Session::put('identity_verified_at', now());

        // تحديث المستخدم
        if (Auth::check()) {
            $user = Auth::user();
            $user->identity_verified = true;
            $user->identity_verified_at = now();
            $user->save();
        }

        return redirect()->intended(route('home'))
            ->with('success', 'Identity verified successfully! You can now access all features.');
    }

    /**
     * Skip identity verification (for development or emergency access).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function skip(Request $request)
    {
        // فقط للمطورين أو في حالة الطوارئ
        if (app()->environment('local') || Auth::user()->hasRole('admin')) {
            Session::put('identity_verified', true);
            Session::put('identity_skipped', true);
            
            return redirect()->route('home')
                ->with('warning', 'Identity verification skipped. Please complete verification for full access.');
        }

        return back()->with('error', 'Cannot skip identity verification.');
    }

    /**
     * Logout and clear verification sessions.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        // تنظيف جلسة التحقق
        Session::forget('identity_verified');
        Session::forget('identity_verified_at');
        Session::forget('identity_skipped');
        Session::forget('cloudflare_verified');
        
        // تسجيل الخروج
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('status', 'You have been logged out successfully.');
    }
}