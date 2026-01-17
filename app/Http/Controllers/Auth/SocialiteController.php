<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\DiscordUser;
use App\Models\SocialAccount;
use App\Models\User;
use App\Settings\DiscordSettings;
use App\Settings\UserSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Exception;

class SocialiteController extends Controller
{
    protected $allowed = ['google', 'github', 'discord'];

    /**
     * Redirect user to OAuth provider.
     */
    public function redirect(Request $request, $provider)
    {
        $provider = strtolower($provider);

        if (!in_array($provider, $this->allowed)) {
            throw new NotFoundHttpException("Provider not supported.");
        }

        $clientId = config("services.{$provider}.client_id");
        $clientSecret = config("services.{$provider}.client_secret");

        if (empty($clientId) || empty($clientSecret)) {
            return redirect()->route('login')->withErrors("OAuth provider '{$provider}' is not configured.");
        }

        if ($provider === 'discord') {
            $discordSettings = app(DiscordSettings::class);
            $scopes = (!empty($discordSettings->bot_token) && !empty($discordSettings->guild_id)) ? ['guilds.join'] : [];
            return Socialite::driver('discord')->scopes($scopes)->redirect();
        }

        return Socialite::driver($provider)->redirect();
    }

    /**
     * Handle callback from OAuth provider.
     */
    public function callback(Request $request, $provider, DiscordSettings $discord_settings = null, UserSettings $user_settings = null)
    {
        $provider = strtolower($provider);

        if (!in_array($provider, $this->allowed)) {
            throw new NotFoundHttpException("Provider not supported.");
        }

        // ---------------- Discord linking ----------------
        if ($provider === 'discord') {
            if (Auth::guest()) {
                return abort(403, 'You must be logged in to link Discord.');
            }

            $user = Auth::user();
            $discord = Socialite::driver('discord')->user();

            $botToken = $discord_settings->bot_token ?? null;
            $guildId = $discord_settings->guild_id ?? null;
            $roleId = $discord_settings->role_id ?? null;

            if (is_null($user->discordUser)) {
                if (DiscordUser::where('id', $discord->id)->exists()) {
                    return redirect()->route('profile.index')->with('error', 'Discord account already linked!');
                }

                DiscordUser::create(array_merge($discord->user, ['user_id' => $user->id]));
                $user->refresh();

                if ($user_settings) {
                    $user->increment('credits', $user_settings->credits_reward_after_verify_discord);
                    $user->increment('server_limit', $user_settings->server_limit_increment_after_verify_discord);
                }
                $user->update(['discord_verified_at' => now()]);
            } else {
                $user->discordUser->update($discord->user);
            }

            // إضافة المستخدم إلى السيرفر وإعطاء الدور
            if (!empty($guildId) && !empty($botToken)) {
                try {
                    $response = Http::withHeaders([
                        'Authorization' => 'Bot '. $botToken,
                        'Content-Type' => 'application/json',
                    ])->put("https://discord.com/api/guilds/{$guildId}/members/{$discord->id}", [
                        'access_token' => $discord->token
                    ]);

                    if ($response->failed()) {
                        throw new Exception("Discord API error: {$response->status()} - " . ($response->json('message') ?? 'Unknown error'));
                    }

                    if (!empty($roleId) && method_exists($user->discordUser, 'addOrRemoveRole')) {
                        $user->discordUser->addOrRemoveRole('add', $roleId);
                    }
                } catch (Exception $e) {
                    logger()->error($e->getMessage());
                    return redirect()->route('profile.index')->with('error', 'Failed to join discord server!');
                }
            }

            return redirect()->route('profile.index')->with('success', 'Discord account linked!');
        }

        // ---------------- Google / GitHub ----------------
        try {
            $socialUser = Socialite::driver($provider)->stateless()->user();
        } catch (Exception $e) {
            return redirect()->route('login')->withErrors('خطأ أثناء استلام بيانات المزود: ' . $e->getMessage());
        }

        $email = $socialUser->getEmail();
        if (!$email) {
            return redirect()->route('login')->withErrors('لم يتم استلام بريد إلكتروني من المزود.');
        }

        // 1) هل يوجد user بنفس الإيميل؟
        $user = User::where('email', $email)->first();

        // avatar/raw helpers
        $rawPayload = method_exists($socialUser, 'user') ? $socialUser->user : (method_exists($socialUser, 'getRaw') ? $socialUser->getRaw() : null);
        $avatar = method_exists($socialUser, 'getAvatar') ? $socialUser->getAvatar() : ($rawPayload['picture'] ?? null);

        if (!$user) {
            // إنشاء مستخدم جديد بالقيم الافتراضية (نضيف provider هنا)
            $defaults = [
                'name' => $socialUser->getName() ?? explode('@', $email)[0],
                'email' => $email,
                'password' => bcrypt(Str::random(16)),
                'credits' => 0,
                'server_limit' => 1,
                'pterodactyl_id' => 0,
                'discord_verified_at' => null,
                'email_verified_at' => now(), // نفعّل الإيميل مباشرة للمستخدمين من OAuth
                'suspended' => 0,
                'provider' => $provider,
            ];

            // التأكد من الأعمدة الموجودة في جدول users
            $columns = Schema::getColumnListing('users');

            // هام: استخدم ARRAY_FILTER_USE_BOTH لأن callback تتلقى القيمة والمفتاح
            $create = array_filter($defaults, function ($value, $key) use ($columns) {
                return in_array($key, $columns);
            }, ARRAY_FILTER_USE_BOTH);

            // إنشاء المستخدم
            $user = User::create($create);

            // حفظ الصورة إذا كانت متاحة
            if ($avatar && in_array('avatar', $columns)) {
                $user->update(['avatar' => $avatar]);
            }
        } else {
            // تحديث المستخدم الموجود لضمان ظهوره في لوحة الإدارة
            $updates = [];

            if (is_null($user->email_verified_at)) {
                $updates['email_verified_at'] = now();
            }
            if ($user->suspended != 0) {
                $updates['suspended'] = 0;
            }
            // نحدّث عمود provider لو موجود ولم يُعبأ
            if (Schema::hasColumn('users', 'provider') && ($user->provider !== $provider)) {
                $updates['provider'] = $provider;
            }
            if ($updates) {
                $user->update($updates);
            }
        }

        // 4) أنشئ أو حدّث social_accounts entry جديد
        // sanitize raw payload — اجعلها مصفوفة دائمًا لتجنب أخطاء الوصول
$rawPayload = $rawPayload ?? [];
if (!is_array($rawPayload)) {
    $rawPayload = (array) $rawPayload;
}

// استخراج provider id بأمان
$providerId = (string) (
    $socialUser->getId() 
    ?? ($rawPayload['id'] ?? null) 
    ?? ($rawPayload['sub'] ?? null) 
    ?? ''
);

try {
    SocialAccount::updateOrCreate(
        [
            'provider' => $provider,
            'provider_id' => $providerId,
        ],
        [
            'user_id' => $user->id,
            'email' => $email,
            'raw' => $rawPayload,
        ]
    );
} catch (Exception $e) {
    logger()->error("Failed to create/update social account: " . $e->getMessage());
    // لا نمنع دخول المستخدم إذا فشل حفظ الـ social_account
}


        Auth::login($user, true);

        return redirect()->intended('/home');
    }
}

