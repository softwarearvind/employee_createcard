<?php

namespace App\Jobs;

use App\Mail\EmployeeWelcomeMail;
use App\Models\Employee;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendEmployeeEmail implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public int $employeeId
    ) {}

    public function handle(): void
    {
        $employee = Employee::find($this->employeeId);

        if (!$employee) {
            return;
        }

        Mail::to($employee->email)
            ->send(new EmployeeWelcomeMail($employee));
    }
}
