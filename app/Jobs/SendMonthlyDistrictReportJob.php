<?php

namespace App\Jobs;

use App\Models\Application;
use App\Notifications\MonthlyDistrictReportNotification;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Notification;

class SendMonthlyDistrictReportJob implements ShouldQueue
{
    use Dispatchable, Queueable, SerializesModels;

    public function handle(): void
    {
        $today = Carbon::today();

        /*
        |--------------------------------------------------------------------------
        | Example:
        | Apr 20 -> May 20
        |--------------------------------------------------------------------------
        */

        $fromDate = $today->copy()
            ->subMonth()
            ->day(20)
            ->startOfDay();

        $toDate = $today->copy()
            ->day(20)
            ->endOfDay();

        /*
        |--------------------------------------------------------------------------
        | Get Districts
        |--------------------------------------------------------------------------
        */

        $districts = Application::query()
            ->whereNotNull('district')
            ->pluck('district')
            ->unique();

        $report = [];

        $totalReceived = 0;

        $totalEvaluated = 0;

        foreach ($districts as $district) {

            /*
            |--------------------------------------------------------------------------
            | Applications Received
            |--------------------------------------------------------------------------
            */

            $received = Application::query()
                ->where('district', $district)
                ->whereBetween('created_at', [$fromDate, $toDate])
                ->count();

            /*
            |--------------------------------------------------------------------------
            | Applications Evaluated
            |--------------------------------------------------------------------------
            */

            $evaluated = Application::query()
                ->where('district', $district)
                ->where('status', 'evaluated')
                ->whereBetween('created_at', [$fromDate, $toDate])
                ->count();

            $totalReceived += $received;

            $totalEvaluated += $evaluated;

            $report[] = [
                'district' => $district,
                'received' => $received,
                'evaluated' => $evaluated,
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | Manager Emails
        |--------------------------------------------------------------------------
        */

        $emails = [
            'anusree+m1@startupmission.in',
            'anusree+m2@startupmission.in',
            'anusree+m3@startupmission.in',
        ];

        /*
        |--------------------------------------------------------------------------
        | Send Mail
        |--------------------------------------------------------------------------
        */

        Notification::route('mail', $emails)
            ->notify(
                new MonthlyDistrictReportNotification(
                    $report,
                    $totalReceived,
                    $totalEvaluated,
                    $fromDate,
                    $toDate
                )
            );
    }
}