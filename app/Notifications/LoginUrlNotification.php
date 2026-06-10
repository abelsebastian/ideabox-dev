<?php

namespace App\Notifications;

use App\Helpers\HashHelper;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\URL;

class LoginUrlNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $token, $expiry;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($token, $expiry)
    {
        $this->token = $token;
        $this->expiry = $expiry;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        // $token_hash = HashHelper::HashId('otp', $this->token);

        // $url = URL::temporarySignedRoute('verify-login', $this->expiry, [ "user" => $notifiable->hid,  "token" => $token_hash ]);
        // $subcopy = "If you're having trouble clicking the 'Login Now' button, copy and paste the URL below into your web browser: ". $url;
        return (new MailMessage)
                    ->subject('Login to Ideabox Portal')
                    ->markdown('mail.otp', ['token' => $this->token]);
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
            //
        ];
    }
}
