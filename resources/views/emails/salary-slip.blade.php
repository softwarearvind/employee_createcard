<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Salary Slip</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-7 col-lg-6">

            <div class="card border-0 shadow-sm">

                <!-- Header -->
                <div class="card-header bg-primary text-white text-center py-4">
                    <h3 class="mb-1">Salary Payment</h3>
                    <small>Salary Slip Notification</small>
                </div>

                <!-- Body -->
                <div class="card-body p-4">

                    <h5 class="mb-3">
                        Hello {{ $payment->employee->name }},
                    </h5>

                    <p class="text-muted">
                        Your salary for
                        <strong>{{ $payment->month }}</strong>
                        has been paid successfully.
                    </p>

                    <!-- Salary Details -->
                    <div class="card bg-light border-0 mb-4">

                        <div class="card-body">

                            <h6 class="fw-bold mb-3">
                                Payment Details
                            </h6>

                            <div class="row mb-2">
                                <div class="col-6 text-muted">
                                    Employee
                                </div>

                                <div class="col-6 text-end fw-semibold">
                                    {{ $payment->employee->name }}
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 text-muted">
                                    Salary Month
                                </div>

                                <div class="col-6 text-end fw-semibold">
                                    {{ $payment->month }}
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-6 text-muted">
                                    Salary
                                </div>

                                <div class="col-6 text-end fw-bold text-success">
                                    ₹{{ number_format($payment->amount, 2) }}
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-6 text-muted">
                                    Payment Date
                                </div>

                                <div class="col-6 text-end fw-semibold">
                                    {{ $payment->payment_date->format('d M Y') }}
                                </div>
                            </div>

                        </div>

                    </div>

                    <!-- Success Message -->
                    <div class="alert alert-success text-center">
                        <strong>✓ Salary Paid Successfully</strong>
                        <br>
                        Your salary slip is attached with this email as a PDF.
                    </div>

                    <p class="text-muted mb-0">
                        Thank you for your valuable contribution to our company.
                    </p>

                </div>

                <!-- Footer -->
                <div class="card-footer text-center text-muted bg-white py-3">
                    <small>
                        This is an automated email. Please do not reply.
                    </small>
                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>
