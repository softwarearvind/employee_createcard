<?php

namespace App\Mail;

use App\Models\SalaryPayment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SalarySlipMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public SalaryPayment $payment,
        public string $pdf
    ) {}

    public function build()
    {
        return $this
            ->subject(
                'Salary Slip - ' . $this->payment->month
            )
            ->view('emails.salary-slip')
            ->attachData(
                $this->pdf,
                'Salary-Slip-' . $this->payment->employee->name . '.pdf',
                [
                    'mime' => 'application/pdf',
                ]
            );
    }
}
