<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            background: #f5f7fb;
            font-size: 13px;
        }

        .salary-card {
            width: 100%;
            background: #fff;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 30px;
        }

        .company-name {
            color: #0d6efd;
            font-weight: 700;
            font-size: 22px;
        }

        .salary-title {
            font-size: 25px;
            font-weight: 700;
            color: #212529;
        }

        .section-title {
            background: #eaf2ff;
            color: #0d6efd;
            font-weight: 600;
            padding: 10px 12px;
            border-left: 4px solid #0d6efd;
            margin-top: 25px;
            margin-bottom: 12px;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
        }

        .info-table td {
            border: 1px solid #dee2e6;
            padding: 10px;
        }

        .label {
            width: 35%;
            background: #f8f9fa;
            font-weight: 600;
            color: #6c757d;
        }

        .amount {
            font-size: 20px;
            font-weight: 700;
            color: #198754;
        }

        .status {
            background: #d1e7dd;
            color: #0f5132;
            padding: 5px 12px;
            border-radius: 20px;
            font-weight: 600;
        }

        .footer {
            margin-top: 35px;
            padding-top: 15px;
            border-top: 1px solid #dee2e6;
            text-align: center;
            color: #6c757d;
            font-size: 11px;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="salary-card">

        <!-- Header -->
        <table width="100%">
            <tr>
                <td style="border:0;">

                    <div class="company-name">
                       ajs webtech pvt ltd
                    </div>

                    <div class="text-muted">
                        Employee Management & Payroll Department
                    </div>

                </td>

                <td style="border:0; text-align:right;">

                    <div class="salary-title">
                        SALARY SLIP
                    </div>

                    <div class="text-muted">
                        {{ $payment->month }}
                    </div>

                </td>
            </tr>
        </table>


        <!-- Employee Information -->
        <div class="section-title">
            Employee Information
        </div>

        <table class="info-table">

            <tr>
                <td class="label">Employee Name</td>
                <td>
                    {{ $payment->employee->name }}
                </td>
            </tr>

            <tr>
                <td class="label">Email</td>
                <td>
                    {{ $payment->employee->email }}
                </td>
            </tr>

            <tr>
                <td class="label">Department</td>
                <td>
                    {{ $payment->employee->department }}
                </td>
            </tr>

            <tr>
                <td class="label">Designation</td>
                <td>
                    {{ $payment->employee->designation }}
                </td>
            </tr>

        </table>


        <!-- Salary Details -->
        <div class="section-title">
            Salary Details
        </div>

        <table class="info-table">

            <tr>
                <td class="label">
                    Monthly Salary
                </td>

                <td class="amount">
                    ₹{{ number_format($payment->amount, 2) }}
                </td>
            </tr>

        </table>


        <!-- Payment Information -->
        <div class="section-title">
            Payment Information
        </div>

        <table class="info-table">

            <tr>
                <td class="label">
                    Payment Date
                </td>

                <td>
                    {{ $payment->payment_date->format('d M Y') }}
                </td>
            </tr>

            <tr>
                <td class="label">
                    Payment Status
                </td>

                <td>
                    <span class="status">
                        {{ ucfirst($payment->status) }}
                    </span>
                </td>
            </tr>

        </table>


        <!-- Signature -->
        <table width="100%" style="margin-top:50px;">
            <tr>
                <td style="border:0;"></td>

                <td style="border:0; width:200px; text-align:center;">
                    Arvind Singh
                    <br>
                    <small>Authorized Signature</small>
                </td>
            </tr>
        </table>


        <!-- Footer -->
        <div class="footer">

            This is a computer-generated salary slip and does not
            require a physical signature.

            <br><br>

            © {{ date('Y') }} Your Company Name. All Rights Reserved.

        </div>

    </div>

</div>

</body>
</html>
