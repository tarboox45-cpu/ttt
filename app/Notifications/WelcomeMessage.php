<?php

namespace App\Notifications;

use App\Models\User;
use App\Settings\UserSettings;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class WelcomeMessage extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * @var User
     */
    private $user;

    private $verification_notice;

    private $server_limit_increment_after_verify_discord;

    private $server_limit_increment_after_verify_email;

    /**
     * Create a new notification instance.
     *
     * @param  User  $user
     */
    public function __construct(User $user)
    {
        $user_settings = new UserSettings();

        $this->user = $user;
        $this->server_limit_increment_after_verify_discord = $user_settings->server_limit_increment_after_verify_discord;
        $this->server_limit_increment_after_verify_email = $user_settings->server_limit_increment_after_verify_email;
        $this->verification_notice = __('Please complete any required verifications to access all features.');
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['database'];
    }

    public function AdditionalLines()
    {
        $AdditionalLine = '';
        $AdditionalLine .= $this->verification_notice . '<br />';
        if ($this->server_limit_increment_after_verify_email != 0) {
            $AdditionalLine .= __('Verifying your e-mail will also increase your Server Limit by ').$this->server_limit_increment_after_verify_email.'. <br />';
        }
        $AdditionalLine .= '<br />';
        if ($this->server_limit_increment_after_verify_discord != 0) {
            $AdditionalLine .= __('Verifying your Discord account will also increase your Server Limit by ').$this->server_limit_increment_after_verify_discord.'. <br />';
        }

        return $AdditionalLine;
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            'title' => __('Getting started!'),
            'content' => '
               <p> '.__('Hello')." <strong>{$this->user->name}</strong>, ".__('Welcome to our dashboard').'!</p>
                <h5>'.__('Verification').'</h5>
                <p>'.__('You can verify your e-mail address and link/verify your Discord account.').'</p>
                <p>
                  '.$this->AdditionalLines().'
                </p>
                <h5>'.__('Information').'</h5>
                <p>'.__('This dashboard can be used to create and delete servers').'.<br /> '.__('These servers can be used and managed on our pterodactyl panel').'.<br /> '.__('If you have any questions, please join our Discord server and #create-a-ticket').'.</p>
                <p>'.__('We hope you can enjoy this hosting experience and if you have any suggestions please let us know').'!</p>
                <p>'.__('Regards').',<br />'.config('app.name', 'Laravel').'</p>
            ',
        ];
    }
}
