<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use App\Settings\GeneralSettings;
use Coderflex\LaravelTurnstile\Rules\TurnstileCheck;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/verify-identity'; // تم التغيير للتوجيه إلى صفحة التحقق من الهوية

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    /**
     * Get the login username to be used by the controller.
     *
     * @return string
     */
    public function username()
    {
        $login = request()->input('email');
        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'name';
        request()->merge([$field => $login]);
        return $field;
    }

    /**
     * The user has been authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  mixed  $user
     * @return mixed
     */
    protected function authenticated(Request $request, $user)
    {
        // تنظيف جلسات التحقق السابقة عند تسجيل الدخول الجديد
        $this->clearIdentitySession($request);
        
        // تحديث وقت آخر ظهور للمستخدم
        $user->last_seen = now();
        $user->save();
        
        // إضافة رسالة ترحيبية للجلسة
        $request->session()->flash('login_success', true);
        $request->session()->flash('login_time', now()->format('Y-m-d H:i:s'));
        
        // إذا كان الطلب AJAX
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'redirect' => route('verify.identity.show'),
                'message' => 'Login successful! Please complete identity verification.'
            ], 200);
        }
        
        // توجيه إلى صفحة التحقق من الهوية في كل مرة
        return redirect()->route('verify.identity.show');
    }

    /**
     * Clear identity verification session
     * تنظيف جلسة التحقق من الهوية
     */
    private function clearIdentitySession(Request $request)
    {
        $request->session()->forget('identity_verified_session');
        $request->session()->forget('identity_verified_at');
        $request->session()->forget('identity_redirect_intended');
        $request->session()->forget('identity_verification_success');
    }

    /**
     * Handle a login request to the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Settings\GeneralSettings  $general_settings
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
     */
    public function login(Request $request, GeneralSettings $general_settings)
    {
        // تحديد قواعد التحقق
        $validationRules = [
            $this->username() => 'required|string',
            'password' => 'required|string',
        ];
        
        // إضافة reCAPTCHA إذا كان مفعلاً
        if ($general_settings->recaptcha_version) {
            switch ($general_settings->recaptcha_version) {
                case "v2":
                    $validationRules['g-recaptcha-response'] = ['required', 'recaptcha'];
                    break;
                case "v3":
                    $validationRules['g-recaptcha-response'] = ['required', 'recaptchav3:recaptchathree,0.5'];
                    break;
                case "turnstile":
                    $validationRules['cf-turnstile-response'] = ['required', new TurnstileCheck()];
                    break;
            }
        }

        // التحقق من صحة البيانات
        try {
            $request->validate($validationRules);
        } catch (ValidationException $e) {
            // إذا كان الطلب AJAX، أرجع JSON
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'errors' => $e->errors(),
                    'message' => 'Validation failed'
                ], 422);
            }
            
            throw $e;
        }

        // التحقق من عدد محاولات الدخول
        if (
            method_exists($this, 'hasTooManyLoginAttempts') &&
            $this->hasTooManyLoginAttempts($request)
        ) {
            $this->fireLockoutEvent($request);
            
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'error' => 'Too many login attempts. Please try again later.'
                ], 429);
            }
            
            return $this->sendLockoutResponse($request);
        }

        // محاولة الدخول
        if ($this->attemptLogin($request)) {
            // تحديث وقت آخر ظهور للمستخدم
            $user = Auth::user();
            $user->last_seen = now();
            $user->save();
            
            // إرسال الاستجابة المناسبة
            if ($request->ajax() || $request->wantsJson()) {
                $request->session()->regenerate();
                $this->clearLoginAttempts($request);
                
                return response()->json([
                    'success' => true,
                    'redirect' => route('verify.identity.show'),
                    'message' => 'Login successful! Please complete identity verification.'
                ], 200);
            }
            
            return $this->sendLoginResponse($request);
        }

        // زيادة عدد المحاولات الفاشلة
        $this->incrementLoginAttempts($request);
        
        // إعداد رسالة الخطأ
        $errorMessage = trans('auth.failed');
        
        // إذا كان الطلب AJAX
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'error' => $errorMessage,
                'message' => $errorMessage
            ], 401);
        }
        
        return $this->sendFailedLoginResponse($request);
    }

    /**
     * Handle a logout request to the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        // تنظيف جلسة التحقق عند تسجيل الخروج
        $this->clearIdentitySession($request);
        
        $this->guard()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'redirect' => '/',
                'message' => 'Logged out successfully!'
            ], 200);
        }
        
        return $this->loggedOut($request) ?: redirect('/');
    }

    /**
     * Send the response after the user was authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    protected function sendLoginResponse(Request $request)
    {
        $request->session()->regenerate();
        $this->clearLoginAttempts($request);
        
        // تنظيف جلسات التحقق السابقة
        $this->clearIdentitySession($request);
        
        // إضافة رسالة ترحيبية
        $request->session()->flash('login_success', true);
        
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'redirect' => route('verify.identity.show'),
                'message' => 'Login successful! Please complete identity verification.'
            ], 200);
        }
        
        // توجيه إلى صفحة التحقق من الهوية في كل مرة
        return redirect()->route('verify.identity.show');
    }

    /**
     * Get the failed login response instance.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Symfony\Component\HttpFoundation\Response
     */
    protected function sendFailedLoginResponse(Request $request)
    {
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'error' => trans('auth.failed'),
                'message' => trans('auth.failed')
            ], 401);
        }
        
        throw ValidationException::withMessages([
            $this->username() => [trans('auth.failed')],
        ]);
    }

    /**
     * The user has logged out of the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return mixed
     */
    protected function loggedOut(Request $request)
    {
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'redirect' => '/',
                'message' => 'Logged out successfully!'
            ], 200);
        }
        
        return redirect('/');
    }

    /**
     * Get the throttle key for the given request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string
     */
    protected function throttleKey(Request $request)
    {
        return strtolower($request->input($this->username())) . '|' . $request->ip();
    }

    /**
     * Get the maximum number of attempts to allow.
     *
     * @return int
     */
    public function maxAttempts()
    {
        return property_exists($this, 'maxAttempts') ? $this->maxAttempts : 5;
    }

    /**
     * Get the number of minutes to throttle for.
     *
     * @return int
     */
    public function decayMinutes()
    {
        return property_exists($this, 'decayMinutes') ? $this->decayMinutes : 1;
    }

    /**
     * Attempt to log the user into the application.
     * محاولة تسجيل دخول المستخدم إلى التطبيق
     *
     * @param  \Illuminate\Http\Request  $request
     * @return bool
     */
    protected function attemptLogin(Request $request)
    {
        return $this->guard()->attempt(
            $this->credentials($request),
            $request->filled('remember')
        );
    }

    /**
     * Get the needed authorization credentials from the request.
     * الحصول على بيانات الاعتماد المطلوبة من الطلب
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    protected function credentials(Request $request)
    {
        return $request->only($this->username(), 'password');
    }

    /**
     * Validate the user login request.
     * التحقق من صحة طلب تسجيل دخول المستخدم
     *
     * @param  \Illuminate\Http\Request  $request
     * @return void
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function validateLogin(Request $request)
    {
        $request->validate([
            $this->username() => 'required|string',
            'password' => 'required|string',
        ]);
    }

    /**
     * Get the post register / login redirect path.
     * الحصول على مسار إعادة التوجيه بعد التسجيل / تسجيل الدخول
     *
     * @return string
     */
    public function redirectPath()
    {
        if (method_exists($this, 'redirectTo')) {
            return $this->redirectTo();
        }

        return property_exists($this, 'redirectTo') ? $this->redirectTo : '/verify-identity';
    }

    /**
     * Check if the user is suspended before login.
     * التحقق مما إذا كان المستخدم موقوفاً قبل تسجيل الدخول
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  mixed  $user
     * @return void
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function checkSuspended(Request $request, $user)
    {
        if ($user->isSuspended()) {
            $this->incrementLoginAttempts($request);
            
            throw ValidationException::withMessages([
                $this->username() => ['Your account has been suspended. Please contact support.'],
            ]);
        }
    }

    /**
     * Get the guard to be used during authentication.
     * الحصول على الحارس المستخدم أثناء المصادقة
     *
     * @return \Illuminate\Contracts\Auth\StatefulGuard
     */
    protected function guard()
    {
        return Auth::guard();
    }
}
