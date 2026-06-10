<?php

namespace App\Notifications;

use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MonthlyDistrictReportNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $report;

    public $totalReceived;

    public $totalEvaluated;

    public Carbon $fromDate;

    public Carbon $toDate;

    public function __construct(
        $report,
        $totalReceived,
        $totalEvaluated,
        $fromDate,
        $toDate
    ) {
        $this->report = $report;

        $this->totalReceived = $totalReceived;

        $this->totalEvaluated = $totalEvaluated;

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
                'Monthly District Application Report - IDEA Box'
            )
            ->markdown('mail.monthly-district-report', [
                'report' => $this->report,
                'totalReceived' => $this->totalReceived,
                'totalEvaluated' => $this->totalEvaluated,
                'fromDate' => $this->fromDate,
                'toDate' => $this->toDate,
            ]);
    }
}