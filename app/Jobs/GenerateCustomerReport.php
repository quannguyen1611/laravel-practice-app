<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class GenerateCustomerReport implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public \App\Models\Customer $customer)
	{
	}

    /**
     * Execute the job.
     */
    public function handle(): void
	{
		sleep(5);   // pretend this is slow work

		\Illuminate\Support\Facades\Log::info("Report generated for {$this->customer->name}");
	}
}
