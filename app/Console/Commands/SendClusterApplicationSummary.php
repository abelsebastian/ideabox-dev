<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Jobs\SendClusterApplicationSummaryEmails;

class SendClusterApplicationSummary extends Command
{
    protected $signature = 'cluster:applications-summary';

    protected $description = 'Send monthly application summary to cluster coordinators';

    public function handle()
    {
        $this->info('Dispatching cluster application summary emails...');

        dispatch(new SendClusterApplicationSummaryEmails());

        $this->info('Job dispatched successfully.');
    }
}