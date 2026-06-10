<?php

namespace App\Jobs;

use App\Models\Application;
use App\Models\User;
use App\Notifications\ClusterApplicationSummaryNotification;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Notification;

class SendClusterApplicationSummaryEmails implements ShouldQueue
{
    use Dispatchable, Queueable, SerializesModels;

    public function handle(): void
    {
        $today = Carbon::today();

        /*
        |--------------------------------------------------------------------------
        | Example:
        | May 15 => Apr 15 to May 15
        |--------------------------------------------------------------------------
        */

        $fromDate = $today->copy()
            ->subMonth()
            ->day(15)
            ->startOfDay();

        $toDate = $today->copy()
            ->day(15)
            ->endOfDay();

        /*
        |--------------------------------------------------------------------------
        | Get all cluster districts
        |--------------------------------------------------------------------------
        */

        $districts = User::query()
            ->where('type', 'cluster')
            ->whereNotNull('district')
            ->pluck('district')
            ->unique();

        foreach ($districts as $district) {

            /*
            |--------------------------------------------------------------------------
            | Applications from district
            |--------------------------------------------------------------------------
            */

            $applications = Application::with('cohort')
                ->where('district', $district)
                ->whereBetween('created_at', [$fromDate, $toDate])
                ->orderBy('created_at', 'DESC')
                ->get();

            if ($applications->isEmpty()) {
                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | Cluster coordinator emails
            |--------------------------------------------------------------------------
            */

            $emails = User::query()
                ->where('type', 'cluster')
                ->where('district', $district)
                ->pluck('email')
                ->filter()
                ->unique()
                ->values()
                ->toArray();

            if (empty($emails)) {
                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | Send mail
            |--------------------------------------------------------------------------
            */

            Notification::route('mail', $emails)
                ->notify(
                    new ClusterApplicationSummaryNotification(
                        $applications,
                        $district,
                        $fromDate,
                        $toDate
                    )
                );
        }
    }
}