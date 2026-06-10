<?php

namespace App\Notifications;

use App\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RequestCommentExpert extends Notification implements ShouldQueue
{
    use Queueable;

    public $applications;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($applications)
    {
        $this->applications = $applications;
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
        $mail =(new MailMessage)
                    ->subject('Request for Comments on Ideabox Applications | Kerala Startup Mission')
                    ->line('You are requested to review the application of the following startups.');

        foreach($this->applications as $key => $application){
            $app = Application::find($application);
            $mail = $mail->line( ($key + 1) . ". " . $app->startup_name );
        }
        return $mail->line('Kindly login to leave you comments')
                    ->action('Login to your Account', route('expert.dashboard'))
                    ->line('Thank you for using our application!');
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
