<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Employees</title>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
          rel="stylesheet">

    <style>
        :root {
            --sidebar-width: 260px;
            --brand: #6366f1;
            --brand-dark: #4f46e5;
            --bg: #f5f7fb;
            --text-muted: #6b7280;
        }

        * {
            box-sizing: border-box;
        }

        body {
            background: var(--bg);
            font-family: Arial, sans-serif;
        }

        /* ================= SIDEBAR ================= */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: var(--sidebar-width);
            background: #111827;
            color: #e5e7eb;
            display: flex;
            flex-direction: column;
            z-index: 1040;
            transition: transform .25s ease;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 22px 20px;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }

        .sidebar-brand .logo-box {
            width: 36px;
            height: 36px;
            border-radius: 9px;
            background: linear-gradient(135deg, var(--brand), #8b5cf6);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: #fff;
            flex-shrink: 0;
        }

        .sidebar-brand .brand-name {
            font-weight: 700;
            font-size: 17px;
            color: #fff;
            line-height: 1.1;
        }

        .sidebar-brand .brand-sub {
            font-size: 11px;
            color: #9ca3af;
        }

        .sidebar-section-label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: #6b7280;
            padding: 18px 20px 6px;
            font-weight: 700;
        }

        .sidebar-nav {
            flex: 1;
            overflow-y: auto;
            padding-bottom: 12px;
        }

        .sidebar-nav .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #cbd5e1;
            padding: 11px 20px;
            font-size: 14px;
            font-weight: 500;
            border-left: 3px solid transparent;
            transition: background .15s ease, color .15s ease;
        }

        .sidebar-nav .nav-link i {
            font-size: 16px;
            width: 20px;
            text-align: center;
        }

        .sidebar-nav .nav-link:hover {
            background: rgba(255,255,255,.06);
            color: #fff;
        }

        .sidebar-nav .nav-link.active {
            background: rgba(99,102,241,.15);
            color: #fff;
            border-left-color: var(--brand);
        }

        .sidebar-footer {
            padding: 16px 20px;
            border-top: 1px solid rgba(255,255,255,.08);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar-footer .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--brand);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 13px;
            flex-shrink: 0;
        }

        .sidebar-footer .user-name {
            font-size: 13px;
            font-weight: 600;
            color: #fff;
        }

        .sidebar-footer .user-role {
            font-size: 11px;
            color: #9ca3af;
        }

        /* ================= MAIN CONTENT ================= */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }

        .topbar {
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
            padding: 14px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        .sidebar-toggle-btn {
            display: none;
            border: 1px solid #e5e7eb;
            background: #fff;
            border-radius: 8px;
            width: 38px;
            height: 38px;
            align-items: center;
            justify-content: center;
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.4);
            z-index: 1030;
        }

        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .sidebar-toggle-btn {
                display: inline-flex;
            }

            .sidebar-overlay.show {
                display: block;
            }
        }

        .page-title {
            font-size: 24px;
            font-weight: 700;
            color: #1f2937;
        }

        .page-subtitle {
            color: var(--text-muted);
            font-size: 14px;
        }

        .main-card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 4px 20px rgba(0,0,0,.06);
        }

        .filter-card {
            border: none;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 4px 20px rgba(0,0,0,.06);
        }

        .form-control,
        .form-select {
            height: 44px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--brand);
            box-shadow: 0 0 0 .2rem rgba(99,102,241,.12);
        }

        .filter-title {
            font-size: 16px;
            font-weight: 700;
            color: #374151;
        }

        .table thead th {
            background: #f8fafc;
            color: #64748b;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            white-space: nowrap;
            padding: 16px;
            border-bottom: 1px solid #e5e7eb;
        }

        .table tbody td {
            padding: 16px;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
        }

        .table tbody tr:hover {
            background: #f8fafc;
        }

        .employee-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #eef2ff;
            color: #4f46e5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        .employee-name {
            font-weight: 600;
            color: #1f2937;
        }

        .employee-id {
            font-size: 12px;
            color: #94a3b8;
        }

        .department-badge {
            background: #f1f5f9;
            color: #475569;
            border-radius: 6px;
            padding: 6px 10px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-active {
            background: #dcfce7;
            color: #15803d;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-inactive {
            background: #fee2e2;
            color: #dc2626;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .salary {
            font-weight: 700;
            color: #111827;
        }

        .btn-add {
            height: 44px;
            border-radius: 8px;
            padding: 0 18px;
            font-weight: 600;
        }

        .btn-reset {
            height: 44px;
            border-radius: 8px;
        }

        .action-btn {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            background: white;
        }

        .table-footer {
            padding: 16px 20px;
        }

        /* Stat cards */
        .stat-card {
            border: none;
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 4px 20px rgba(0,0,0,.06);
            padding: 18px 20px;
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .stat-icon {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .stat-value {
            font-size: 20px;
            font-weight: 700;
            color: #111827;
            line-height: 1.1;
        }

        .stat-label {
            font-size: 12px;
            color: var(--text-muted);
        }
    </style>
</head>

<body>

{{-- SIDEBAR OVERLAY (mobile) --}}
<div class="sidebar-overlay" id="sidebarOverlay"></div>

{{-- ================= SIDEBAR ================= --}}
<aside class="sidebar" id="sidebar">

    <div class="sidebar-brand">
        <div class="logo-box">HR</div>
        <div>
            <div class="brand-name">HR Suite</div>
            <div class="brand-sub">Workforce Management</div>
        </div>
    </div>

    <nav class="sidebar-nav">

        <div class="sidebar-section-label">Main</div>

        <a href="#" class="nav-link">
            <i class="bi bi-grid-1x2"></i>
            Dashboard
        </a>

        <a href="{{ route('employee.list') }}" class="nav-link active">
            <i class="bi bi-people"></i>
            Employees
        </a>

        <a href="#" class="nav-link">
            <i class="bi bi-diagram-3"></i>
            Departments
        </a>

        <a href="#" class="nav-link">
            <i class="bi bi-calendar-check"></i>
            Attendance
        </a>

        <a href="#" class="nav-link">
            <i class="bi bi-cash-coin"></i>
            Payroll
        </a>

        <div class="sidebar-section-label">Manage</div>

        <a href="#" class="nav-link">
            <i class="bi bi-file-earmark-text"></i>
            Reports
        </a>

        <a href="#" class="nav-link">
            <i class="bi bi-gear"></i>
            Settings
        </a>

        <a href="#" class="nav-link">
            <i class="bi bi-question-circle"></i>
            Help &amp; Support
        </a>

    </nav>

    <div class="sidebar-footer">
        <div class="user-avatar">A</div>
        <div>
            <div class="user-name">Admin User</div>
            <div class="user-role">Administrator</div>
        </div>
    </div>

</aside>

{{-- ================= MAIN CONTENT ================= --}}
<div class="main-content">

    {{-- TOPBAR --}}
    <div class="topbar">

        <div class="d-flex align-items-center gap-3">

            <button class="sidebar-toggle-btn" id="sidebarToggle">
                <i class="bi bi-list fs-5"></i>
            </button>

            <div>
                <div class="page-title mb-0">Employees</div>
                <div class="page-subtitle">Manage and monitor all employees</div>
            </div>

        </div>

        <div class="d-flex align-items-center gap-3">

            <button class="action-btn position-relative">
                <i class="bi bi-bell"></i>
            </button>

            <a href="#" class="btn btn-primary btn-add">
                <i class="bi bi-plus-lg me-1"></i>
                Add Employee
            </a>

        </div>

    </div>

    <div class="container-fluid px-4 py-4">

        {{-- STAT CARDS --}}
        <div class="row g-3 mb-4">

            <div class="col-lg-3 col-md-6">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#eef2ff;color:#4f46e5;">
                        <i class="bi bi-people"></i>
                    </div>
                    <div>
                        <div class="stat-value">  {{ $totalEmployees }}</div>
                        <div class="stat-label">Total Employees</div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#dcfce7;color:#15803d;">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <div>
                        <div class="stat-value">{{ $activeEmployees }}</div>
                        <div class="stat-label">Active</div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#fee2e2;color:#dc2626;">
                        <i class="bi bi-x-circle"></i>
                    </div>
                    <div>
                        <div class="stat-value">{{ $inactiveEmployees }}</div>
                        <div class="stat-label">Inactive</div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#fef3c7;color:#b45309;">
                        <i class="bi bi-diagram-3"></i>
                    </div>
                    <div>
                        <div class="stat-value">{{ $departments }}</div>
                        <div class="stat-label">Departments</div>
                    </div>
                </div>
            </div>

        </div>


        {{-- FILTER CARD --}}
        <form method="GET" action="{{ route('employee.list') }}">

            <div class="card filter-card mb-4">

                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <div class="filter-title">
                            <i class="bi bi-funnel me-2"></i>
                            Filter Employees
                        </div>

                        <a href="{{ route('employee.list') }}"
                           class="btn btn-light border btn-reset">

                            <i class="bi bi-arrow-counterclockwise me-1"></i>
                            Reset

                        </a>

                    </div>


                    <div class="row g-3">

                        {{-- SEARCH --}}
                        <div class="col-lg-4 col-md-6">

                            <label class="form-label small fw-semibold">
                                Search
                            </label>

                            <div class="input-group">

                                <span class="input-group-text bg-white">
                                    <i class="bi bi-search"></i>
                                </span>

                                <input type="text"
                                       name="search"
                                       value="{{ request('search') }}"
                                       class="form-control"
                                       placeholder="Search name, email or phone">

                            </div>

                        </div>


                        {{-- DEPARTMENT --}}
                        <div class="col-lg-2 col-md-6">

                            <label class="form-label small fw-semibold">
                                Department
                            </label>

                            <select name="department"
                                    class="form-select">

                                <option value="">
                                    All Departments
                                </option>

                                <option value="IT"
                                    {{ request('department') == 'IT' ? 'selected' : '' }}>
                                    IT
                                </option>

                                <option value="HR"
                                    {{ request('department') == 'HR' ? 'selected' : '' }}>
                                    HR
                                </option>

                                <option value="Sales"
                                    {{ request('department') == 'Sales' ? 'selected' : '' }}>
                                    Sales
                                </option>

                                <option value="Finance"
                                    {{ request('department') == 'Finance' ? 'selected' : '' }}>
                                    Finance
                                </option>

                                <option value="Marketing"
                                    {{ request('department') == 'Marketing' ? 'selected' : '' }}>
                                    Marketing
                                </option>

                            </select>

                        </div>


                        {{-- DESIGNATION --}}
                        <div class="col-lg-2 col-md-6">

                            <label class="form-label small fw-semibold">
                                Designation
                            </label>

                            <select name="designation"
                                    class="form-select">

                                <option value="">
                                    All Designations
                                </option>

                                <option value="Developer"
                                    {{ request('designation') == 'Developer' ? 'selected' : '' }}>
                                    Developer
                                </option>

                                <option value="Manager"
                                    {{ request('designation') == 'Manager' ? 'selected' : '' }}>
                                    Manager
                                </option>

                                <option value="HR Executive"
                                    {{ request('designation') == 'HR Executive' ? 'selected' : '' }}>
                                    HR Executive
                                </option>

                                <option value="Accountant"
                                    {{ request('designation') == 'Accountant' ? 'selected' : '' }}>
                                    Accountant
                                </option>

                            </select>

                        </div>


                        {{-- STATUS --}}
                        <div class="col-lg-2 col-md-6">

                            <label class="form-label small fw-semibold">
                                Status
                            </label>

                            <select name="status"
                                    class="form-select">

                                <option value="">
                                    All Status
                                </option>

                                <option value="active"
                                    {{ request('status') == 'active' ? 'selected' : '' }}>
                                    Active
                                </option>

                                <option value="inactive"
                                    {{ request('status') == 'inactive' ? 'selected' : '' }}>
                                    Inactive
                                </option>

                            </select>

                        </div>


                        {{-- JOINING DATE --}}
                        <div class="col-lg-2 col-md-6">

                            <label class="form-label small fw-semibold">
                                Joining Date
                            </label>

                            <input type="date"
                                   name="joining_date"
                                   value="{{ request('joining_date') }}"
                                   class="form-control">

                        </div>


                        {{-- SALARY FROM --}}
                        <div class="col-lg-3 col-md-6">

                            <label class="form-label small fw-semibold">
                                Minimum Salary
                            </label>

                            <input type="number"
                                   name="salary_from"
                                   value="{{ request('salary_from') }}"
                                   class="form-control"
                                   placeholder="₹ 20,000">

                        </div>


                        {{-- SALARY TO --}}
                        <div class="col-lg-3 col-md-6">

                            <label class="form-label small fw-semibold">
                                Maximum Salary
                            </label>

                            <input type="number"
                                   name="salary_to"
                                   value="{{ request('salary_to') }}"
                                   class="form-control"
                                   placeholder="₹ 50,000">

                        </div>


                        {{-- APPLY BUTTON --}}
                        <div class="col-lg-2 col-md-6 d-flex align-items-end">

                            <button type="submit"
                                    class="btn btn-primary w-100">

                                <i class="bi bi-search me-1"></i>
                                Apply Filter

                            </button>

                        </div>

                    </div>

                </div>

            </div>

        </form>


        {{-- TABLE --}}
        <div class="card main-card">

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table mb-0">

                        <thead>

                        <tr>

                            <th>#</th>

                            <th>Emp Name</th>

                            <th>Contact</th>



                            <th>Designation</th>

                            <th>Salary</th>

                            <th>Joining Date</th>



                            <th class="text-end">
                                Action
                            </th>

                        </tr>

                        </thead>

                        <tbody>

                        @forelse($employees as $employee)

                            <tr>

                                {{-- ID --}}
                                <td>
                                    {{ $employee->id }}
                                </td>


                                {{-- EMPLOYEE --}}
                                <td>

                                    <div class="d-flex align-items-center">

                                        <div class="employee-avatar">

                                            {{ strtoupper(substr($employee->name, 0, 1)) }}

                                        </div>

                                        <div class="ms-3">

                                            <div class="employee-name">
                                                {{ $employee->name }}
                                            </div>

                                            <div class="employee-id">
                                                Employee #{{ $employee->id }}
                                            </div>

                                        </div>

                                    </div>

                                </td>


                                {{-- CONTACT --}}
                                <td>

                                    <div class="small fw-semibold">
                                        {{ $employee->email }}
                                    </div>

                                    <div class="small text-muted mt-1">
                                        <i class="bi bi-telephone me-1"></i>
                                        {{ $employee->phone }}
                                    </div>

                                </td>


                                {{-- DEPARTMENT --}}



                                {{-- DESIGNATION --}}
                                <td>
                                    {{ $employee->designation }}
                                </td>


                                {{-- SALARY --}}
                                <td>

                                    <span class="salary">
                                        ₹{{ number_format($employee->salary, 2) }}
                                    </span>

                                </td>


                                {{-- JOINING DATE --}}
                                <td>

                                    <span class="small">

                                        {{ $employee->joining_date
                                            ? $employee->joining_date->format('d M Y')
                                            : '-' }}

                                    </span>

                                </td>


                                {{-- STATUS --}}
                                <td>

                                    @if($employee->status === 'active')

                                        <span class="status-active">
                                            <i class="bi bi-check-circle me-1"></i>
                                            Active
                                        </span>

                                    @else

                                        <span class="status-inactive">
                                            <i class="bi bi-x-circle me-1"></i>
                                            Inactive
                                        </span>

                                    @endif

                                </td>


                                {{-- ACTION --}}
                                <td class="text-end">

                                    <div class="dropdown">

                                        <button class="action-btn"
                                                type="button"
                                                data-bs-toggle="dropdown">

                                            <i class="bi bi-three-dots"></i>

                                        </button>


<ul class="dropdown-menu dropdown-menu-end shadow-sm">

    <li>
    <a href="{{ route('employee.card.create', $employee->id) }}"
       class="dropdown-item">

        <i class="bi bi-person-badge me-2"></i>
        Create Card

    </a>
</li>


 <li>

<a href="#"class="dropdown-item"
   data-bs-toggle="modal"
   data-bs-target="#viewEmployeeModal{{ $employee->id }}">
    <i class="bi bi-eye me-2"></i>
    View

</a>

                                            </li>


                                            <li>

                                                <a href="#"
                                                   class="dropdown-item">

                                                    <i class="bi bi-pencil me-2"></i>
                                                    Edit

                                                </a>

                                            </li>

                                           <li>
    <form action="{{ route('salary.pay', $employee->id) }}"
          method="POST">

        @csrf

        <button type="submit"
                class="dropdown-item">

            <i class="bi bi-cash-stack me-2"></i>
            Pay Salary

        </button>

    </form>
</li>



                                            <li>
                                                <hr class="dropdown-divider">
                                            </li>


                                            <li>

                                                <form method="POST"
                                                      action="#">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="dropdown-item text-danger">

                                                        <i class="bi bi-trash me-2"></i>
                                                        Delete

                                                    </button>

                                                </form>

                                            </li>

                                        </ul>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="9"
                                    class="text-center py-5">

                                    <i class="bi bi-people fs-1 text-muted"></i>

                                    <h6 class="mt-3">
                                        No employees found
                                    </h6>

                                    <p class="text-muted small">
                                        Try changing your filters.
                                    </p>

                                </td>

                                <div class="modal fade"
     id="viewEmployeeModal{{ $employee->id }}"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered modal-lg">

        <div class="modal-content border-0 shadow">

            {{-- Header --}}
            <div class="modal-header bg-primary text-white">

                <h5 class="modal-title">
                    <i class="bi bi-person-badge me-2"></i>
                    Employee Details
                </h5>

                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal">
                </button>

            </div>

            {{-- Body --}}
            <div class="modal-body p-4">

                {{-- Employee Header --}}
                <div class="d-flex align-items-center mb-4">

                    <div class="employee-avatar"
                         style="width:60px;height:60px;font-size:22px;">

                        {{ strtoupper(substr($employee->name, 0, 1)) }}

                    </div>

                    <div class="ms-3">

                        <h5 class="mb-1">
                            {{ $employee->name }}
                        </h5>

                        <small class="text-muted">
                            Employee #{{ $employee->id }}
                        </small>

                    </div>

                </div>


                {{-- Employee Information --}}
                <div class="row g-3">

                    <div class="col-md-6">

                        <div class="border rounded p-3">

                            <small class="text-muted">
                                Employee Name
                            </small>

                            <div class="fw-semibold mt-1">
                                {{ $employee->name }}
                            </div>

                        </div>

                    </div>


                    <div class="col-md-6">

                        <div class="border rounded p-3">

                            <small class="text-muted">
                                Email
                            </small>

                            <div class="fw-semibold mt-1">
                                {{ $employee->email }}
                            </div>

                        </div>

                    </div>


                    <div class="col-md-6">

                        <div class="border rounded p-3">

                            <small class="text-muted">
                                Phone
                            </small>

                            <div class="fw-semibold mt-1">
                                {{ $employee->phone }}
                            </div>

                        </div>

                    </div>


                    <div class="col-md-6">

                        <div class="border rounded p-3">

                            <small class="text-muted">
                                Department
                            </small>

                            <div class="fw-semibold mt-1">
                                {{ $employee->department ?? '-' }}
                            </div>

                        </div>

                    </div>


                    <div class="col-md-6">

                        <div class="border rounded p-3">

                            <small class="text-muted">
                                Designation
                            </small>

                            <div class="fw-semibold mt-1">
                                {{ $employee->designation }}
                            </div>

                        </div>

                    </div>


                    <div class="col-md-6">

                        <div class="border rounded p-3">

                            <small class="text-muted">
                                Salary
                            </small>

                            <div class="fw-bold text-success mt-1">
                                ₹{{ number_format($employee->salary, 2) }}
                            </div>

                        </div>

                    </div>


                    <div class="col-md-6">

                        <div class="border rounded p-3">

                            <small class="text-muted">
                                Joining Date
                            </small>

                            <div class="fw-semibold mt-1">

                                {{ $employee->joining_date
                                    ? $employee->joining_date->format('d M Y')
                                    : '-' }}

                            </div>

                        </div>

                    </div>


                    <div class="col-md-6">

                        <div class="border rounded p-3">

                            <small class="text-muted">
                                Status
                            </small>

                            <div class="mt-1">

                                @if($employee->status == 'active')

                                    <span class="badge bg-success">
                                        Active
                                    </span>

                                @else

                                    <span class="badge bg-danger">
                                        Inactive
                                    </span>

                                @endif

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            {{-- Footer --}}
            <div class="modal-footer">

                <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">

                    Close

                </button>

            </div>

        </div>

    </div>

</div>

                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>

            </div>


            {{-- FOOTER --}}
            <div class="table-footer border-top">

                <div class="d-flex justify-content-end align-items-center">

                    {{ $employees->links() }}

                </div>

            </div>

        </div>

    </div>

</div>

{{-- VIEW EMPLOYEE MODAL --}}



{{-- Bootstrap JS --}}


<script>
    alert('Welcome to the Employee Management System!');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const toggleBtn = document.getElementById('sidebarToggle');

    function openSidebar() {
        sidebar.classList.add('show');
        overlay.classList.add('show');
    }

    function closeSidebar() {
        sidebar.classList.remove('show');
        overlay.classList.remove('show');
    }

    toggleBtn.addEventListener('click', function () {
        sidebar.classList.contains('show') ? closeSidebar() : openSidebar();
    });

    overlay.addEventListener('click', closeSidebar);
</script>

</body>
</html>
