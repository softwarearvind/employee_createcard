<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Welcome to Our Company</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #f4f6f8;
            font-family: Arial, Helvetica, sans-serif;
            color: #333333;
        }

        .email-wrapper {
            width: 100%;
            padding: 40px 15px;
        }

        .email-container {
            max-width: 600px;
            margin: auto;
            background: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        .header {
            background: #2563eb;
            padding: 30px;
            text-align: center;
            color: #ffffff;
        }

        .header h1 {
            margin: 0;
            font-size: 26px;
        }

        .header p {
            margin: 8px 0 0;
            font-size: 14px;
            opacity: 0.9;
        }

        .content {
            padding: 35px;
        }

        .content h2 {
            margin-top: 0;
            color: #1f2937;
            font-size: 22px;
        }

        .content p {
            font-size: 15px;
            line-height: 1.7;
            color: #555555;
        }

        .employee-card {
            margin: 25px 0;
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 20px;
        }

        .employee-row {
            padding: 10px 0;
            border-bottom: 1px solid #e5e7eb;
        }

        .employee-row:last-child {
            border-bottom: none;
        }

        .label {
            display: inline-block;
            width: 130px;
            font-weight: bold;
            color: #374151;
        }

        .value {
            color: #2563eb;
            font-weight: 600;
        }

        .footer {
            background: #f8fafc;
            text-align: center;
            padding: 20px;
            border-top: 1px solid #e5e7eb;
        }

        .footer p {
            margin: 4px 0;
            font-size: 12px;
            color: #888888;
        }

        @media (max-width: 600px) {
            .content {
                padding: 25px 20px;
            }

            .label {
                display: block;
                width: auto;
                margin-bottom: 4px;
            }
        }
    </style>
</head>

<body>

<div class="email-wrapper">

    <div class="email-container">

        <!-- Header -->
        <div class="header">
            <h1>Welcome to Our Company</h1>
            <p>We're happy to have you with us</p>
        </div>

        <!-- Content -->
        <div class="content">

            <h2>Hello {{ $employee->name }}, 👋</h2>

            <p>
                Welcome to our company! We are delighted to have you
                as a part of our team. We look forward to your valuable
                contribution and a successful journey together.
            </p>

            <!-- Employee Details -->
            <div class="employee-card">

                <div class="employee-row">
                    <span class="label">Name:</span>
                    <span class="value">
                        {{ $employee->name }}
                    </span>
                </div>

                <div class="employee-row">
                    <span class="label">Department:</span>
                    <span class="value">
                        {{ $employee->department }}
                    </span>
                </div>

                <div class="employee-row">
                    <span class="label">Designation:</span>
                    <span class="value">
                        {{ $employee->designation }}
                    </span>
                </div>

            </div>

            <p>
                Please feel free to reach out to the HR team if you
                have any questions or need any assistance.
            </p>

            <p>
                Once again, welcome to the team!
            </p>

            <p>
                <strong>Best Regards,</strong><br>
                HR Team<br>
                Our Company
            </p>

        </div>

        <!-- Footer -->
        <div class="footer">
            <p>© {{ date('Y') }} Our Company. All rights reserved.</p>
            <p>This is an automated email. Please do not reply directly.</p>
        </div>

    </div>

</div>

</body>
</html>
