<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Employee ID Card</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
        rel="stylesheet"
    >

    <style>
        body {
            background: #f4f6f9;
        }

        .id-card {
            width: 380px;
            border-radius: 20px;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }

        .card-header-custom {
            background: linear-gradient(135deg, #0d6efd, #084298);
            color: white;
            padding: 25px 20px 55px;
            text-align: center;
        }

        .company-name {
            font-size: 22px;
            font-weight: 700;
        }

        .employee-photo {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            border: 5px solid #fff;
            object-fit: cover;
            margin-top: -55px;
            background: #eee;
        }

        .employee-name {
            font-size: 22px;
            font-weight: 700;
            margin-top: 10px;
        }

        .designation {
            color: #6c757d;
        }

        .info-box {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 12px;
            margin-bottom: 10px;
        }

        .info-label {
            font-size: 12px;
            color: #6c757d;
        }

        .info-value {
            font-weight: 600;
            font-size: 14px;
        }

        .card-footer-custom {
            background: #f8f9fa;
            padding: 15px;
            text-align: center;
            font-size: 12px;
            color: #6c757d;
        }
    </style>
</head>

<body>

<div class="container py-5">

    <!-- Page Heading -->
    <div class="text-center mb-4">
        <h2 class="fw-bold">Employee ID Card</h2>
        <p class="text-muted">
            Employee identity card preview
        </p>
    </div>


    <!-- ID CARD -->
    <div class="id-card mx-auto">

        <!-- Header -->
        <div class="card-header-custom">

            <div class="company-name">
                ABC Technologies
            </div>

            <small>
                Employee Identity Card
            </small>

        </div>


        <!-- Employee Photo -->
        <div class="text-center">

            <img
                src="https://via.placeholder.com/110"
                class="employee-photo"
                alt="Employee Photo"
            >

        </div>


        <!-- Employee Name -->
        <div class="text-center px-3">

            <div class="employee-name">
                {{ $employee->name }}
            </div>

            <div class="designation">
                {{ $employee->designation }}
            </div>

        </div>


        <!-- Employee Information -->
        <div class="p-4">

            <div class="row">

                <!-- Email -->
                <div class="col-12">
                    <div class="info-box">

                        <div class="info-label">
                            <i class="bi bi-envelope me-1"></i>
                            Email
                        </div>

                        <div class="info-value">
                            {{ $employee->email }}
                        </div>

                    </div>
                </div>


                <!-- Phone -->
                <div class="col-12">
                    <div class="info-box">

                        <div class="info-label">
                            <i class="bi bi-telephone me-1"></i>
                            Phone
                        </div>

                        <div class="info-value">
                            {{ $employee->phone }}
                        </div>

                    </div>
                </div>


                <!-- Department -->
                <div class="col-6">
                    <div class="info-box">

                        <div class="info-label">
                            Department
                        </div>

                        <div class="info-value">
                            {{ $employee->department }}
                        </div>

                    </div>
                </div>


                <!-- Joining Date -->
                <div class="col-6">
                    <div class="info-box">

                        <div class="info-label">
                            Joining Date
                        </div>

                        <div class="info-value">
                            {{ \Carbon\Carbon::parse($employee->joining_date)->format('d M Y') }}
                        </div>

                    </div>
                </div>

            </div>


            <!-- Status -->
            <div class="text-center mt-2">

                @if($employee->status === 'active')

                    <span class="badge bg-success px-3 py-2">
                        <i class="bi bi-check-circle me-1"></i>
                        Active Employee
                    </span>

                @else

                    <span class="badge bg-danger px-3 py-2">
                        <i class="bi bi-x-circle me-1"></i>
                        Inactive
                    </span>

                @endif

            </div>

        </div>


        <!-- Footer -->
        <div class="card-footer-custom">

            <div>
                This card is property of ABC Technologies.
            </div>

            <strong>
                Employee ID: EMP-{{ str_pad($employee->id, 4, '0', STR_PAD_LEFT) }}
            </strong>

        </div>

    </div>


    <!-- Buttons -->
    <div class="text-center mt-4">

        <button
            onclick="window.print()"
            class="btn btn-primary px-4"
        >
            <i class="bi bi-printer me-2"></i>
            Print Card
        </button>

        <a
            href=""
            class="btn btn-secondary px-4"
        >
            <i class="bi bi-arrow-left me-2"></i>
            Back
        </a>

    </div>

</div>

</body>
</html>
