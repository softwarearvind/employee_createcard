<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;
use App\Mail\SalarySlipMail;
use App\Models\SalaryPayment;


class SendSalarySlipJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public int $paymentId
    ) {}

    public function handle()
    {
        $payment = SalaryPayment::with('employee')
            ->findOrFail($this->paymentId);

        Mail::to($payment->employee->email)
            ->send(new SalarySlipMail($payment));
    }
}
