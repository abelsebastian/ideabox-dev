<?php

namespace App\Notifications;

use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Collection;

class ClusterApplicationSummaryNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public Collection $applications;

    public string $district;

    public Carbon $fromDate;

    public Carbon $toDate;

    public function __construct(
        $applications,
        $district,
        $fromDate,
        $toDate
    ) {
        $this->applications = collect($applications);

        $this->district = $district;

        $this->fromDate = $fromDate;

        $this->toDate = $toDate;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject(
                "Applications Received Report - {$this->district} (" .
                $this->fromDate->format('d M Y') .
                " - " .
                $this->toDate->format('d M Y') .
                ")"
            )
            ->markdown('mail.cluster-application-summary', [
                'applications' => $this->applications,
                'district' => $this->district,
                'fromDate' => $this->fromDate,
                'toDate' => $this->toDate,
            ]);
    }
}