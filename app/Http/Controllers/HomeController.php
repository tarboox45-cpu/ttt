<?php

namespace App\Http\Controllers;

use App\Models\PartnerDiscount;
use App\Models\UsefulLink;
use App\Settings\GeneralSettings;
use App\Settings\WebsiteSettings;
use App\Settings\ReferralSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class HomeController extends Controller
{

    public function __construct()
    {
        $this->middleware(['auth', 'checkSuspended', 'verify.identity']);
    }

    /**
     * Show the application dashboard
     */
    public function index(Request $request, GeneralSettings $general_settings, WebsiteSettings $website_settings, ReferralSettings $referral_settings)
    {
        // التحقق من أن الهوية تم التحقق منها في هذه الجلسة
        if (!$request->session()->get('identity_verified_session')) {
            return redirect()->route('verify.identity.show')
                ->with('error', 'Please complete identity verification first.');
        }
        
        $user = Auth::user();
        
        // التحقق من رسائل النجاح في الجلسة
        $verificationComplete = $request->session()->get('identity_verification_success');
        if ($verificationComplete) {
            $request->session()->flash('verification_complete', true);
            $request->session()->forget('identity_verification_success');
        }
        
        // التحقق من رسائل تسجيل الدخول الناجح
        $loginSuccess = $request->session()->get('login_success');
        if ($loginSuccess) {
            $request->session()->flash('login_welcome', true);
            $request->session()->forget('login_success');
        }
        
        // التحقق من رسائل التسجيل الناجح
        $registrationSuccess = $request->session()->get('registration_success');
        if ($registrationSuccess) {
            $request->session()->flash('registration_welcome', true);
            $request->session()->forget('registration_success');
        }
        
        return view('home')->with([
            'usage' => $user->monthlyUsage(),
            'wallet_balance' => $user->wallet_balance,
            'useful_links_dashboard' => UsefulLink::where("position","like","%dashboard%")->get()->sortby("id"),
            'numberOfReferrals' => DB::table('user_referrals')->where('referral_id', '=', $user->id)->count(),
            'partnerDiscount' => PartnerDiscount::where('user_id', $user->id)->first(),
            'myDiscount' => PartnerDiscount::getDiscount(),
            'general_settings' => $general_settings,
            'website_settings' => $website_settings,
            'referral_settings' => $referral_settings,
            'identity_verified_at' => $request->session()->get('identity_verified_at'),
            'identity_verified_session' => $request->session()->get('identity_verified_session')
        ]);
    }
    
    /**
     * API endpoint to verify identity via AJAX
     */
    public function verifyIdentityAjax(Request $request)
    {
        $user = Auth::user();
        
        // وضع علامة التحقق في الجلسة
        $request->session()->put('identity_verified_session', true);
        $request->session()->put('identity_verified_at', now());
        
        // تحديث حقل الهوية في قاعدة البيانات
        $user->identity_verified = true;
        $user->save();
        
        return response()->json([
            'success' => true,
            'message' => 'Identity verified successfully',
            'redirect_url' => route('home'),
            'verified_at' => now()->format('Y-m-d H:i:s')
        ]);
    }
    
    /**
     * Check identity verification status
     */
    public function checkIdentityStatus(Request $request)
    {
        $user = Auth::user();
        
        return response()->json([
            'identity_verified' => $request->session()->get('identity_verified_session', false),
            'identity_verified_at' => $request->session()->get('identity_verified_at'),
            'user_identity_verified' => $user->identity_verified,
            'session_has_identity' => $request->session()->has('identity_verified_session')
        ]);
    }
    
    /**
     * Reset identity verification for testing
     */
    public function resetIdentityVerification(Request $request)
    {
        // تنظيف جلسة التحقق
        $request->session()->forget('identity_verified_session');
        $request->session()->forget('identity_verified_at');
        $request->session()->forget('identity_redirect_intended');
        
        return redirect()->route('verify.identity.show')
            ->with('info', 'Identity verification has been reset. You will see the verification page again.');
    }
}
