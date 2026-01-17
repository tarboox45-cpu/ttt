<?php

namespace App\Listeners;

use App\Settings\UserSettings;

class Verified
{
    private $server_limit_increment_after_verify_email;

    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct(UserSettings $user_settings)
    {
        $this->server_limit_increment_after_verify_email = $user_settings->server_limit_increment_after_verify_email;
    }

    /**
     * Handle the event.
     *
     * @param  object  $event
     * @return void
     */
    public function handle($event)
    {
        if (!$event->user->email_verified_reward) {
            $event->user->increment('server_limit', $this->server_limit_increment_after_verify_email);
            $event->user->update(['email_verified_reward' => true]);
        }
    }
}
