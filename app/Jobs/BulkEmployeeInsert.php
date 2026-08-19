<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Models\Employee;

class BulkEmployeeInsert implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public array $employees
    ) {
    }


    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Employee::insert($this->employees);
    }
}
