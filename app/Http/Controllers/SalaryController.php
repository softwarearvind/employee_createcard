<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\SalaryPayment;
use Illuminate\Support\Facades\Mail;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Mail\SalarySlipMail;

class SalaryController extends Controller
{
    public function pay(Employee $employee)
    {
        // Check salary already paid
        $alreadyPaid = SalaryPayment::where('employee_id', $employee->id)
            ->where('month', now()->format('Y-m'))
            ->where('status', 'paid')
            ->exists();

        if ($alreadyPaid) {
            return back()->with(
                'error',
                'Salary already paid for this month.'
            );
        }

        // Create payment
        $payment = SalaryPayment::create([
            'employee_id' => $employee->id,
            'amount' => $employee->salary,
            'payment_date' => now(),
            'month' => now()->format('Y-m'),
            'status' => 'paid',
            'payment_reference' => 'SAL-' . now()->format('YmdHis'),
        ]);

        // Generate PDF
        $pdf = Pdf::loadView('salary.pdf', [
            'payment' => $payment->load('employee')
        ]);

        // Send email with PDF attachment
        Mail::to($employee->email)->send(
            new SalarySlipMail(
                $payment,
                $pdf->output()
            )
        );

        return back()->with(
            'success',
            'Salary paid and salary slip sent successfully.'
        );
    }
}
