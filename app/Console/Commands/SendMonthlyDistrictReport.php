<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Jobs\SendMonthlyDistrictReportJob;

class SendMonthlyDistrictReport extends Command
{
    protected $signature = 'report:monthly-district';

    protected $description = 'Send monthly district application report to managers';

    public function handle()
    {
        $this->info('Dispatching monthly district report...');

        dispatch(new SendMonthlyDistrictReportJob());

        $this->info('Job dispatched successfully.');
    }
}