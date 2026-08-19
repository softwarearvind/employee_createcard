<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Jobs\BulkEmployeeInsert;
use App\Jobs\SendEmployeeEmail;
use App\Models\Employee;

class EmployeeController extends Controller
{
    public function bulkInsert()
{
    $data = [];

    for ($i = 1; $i <= 10000; $i++) {

        $data[] = [
            'name' => 'Employee ' . $i,
            'email' => 'welcome' . $i . '@gmail.com',
            'phone' => '98734' . str_pad($i, 5, '0', STR_PAD_LEFT),
            'department' => 'Software Development',
            'designation' => 'java Developer',
            'salary' => 46000.00,
            'joining_date' => now()->toDateString(),
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    foreach (array_chunk($data, 1000) as $chunk) {
        BulkEmployeeInsert::dispatch($chunk);
    }

    return response()->json([
        'message' => '10,000 employees queue mein dispatch ho gaye.'
    ]);
}


public function sendEmails()
{
    Employee::chunkById(1000, function ($employees) {

        foreach ($employees as $employee) {

            SendEmployeeEmail::dispatch($employee->id);
        }

    });

    return response()->json([
        'message' => 'All employee email jobs dispatched successfully.'
    ]);
}

public function index(Request $request)
{
    $query = Employee::query();
    $totalEmployees = Employee::count();
    $activeEmployees = Employee::where('status', 'active')->count();
    $inactiveEmployees = Employee::where('status', 'inactive')->count();
    $departments = Employee::pluck('department')->unique()->count();

    // Search
    if ($request->filled('search')) {

        $search = $request->search;

        $query->where(function ($q) use ($search) {

            $q->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('phone', 'like', "%{$search}%");

        });
    }

    // Department
    if ($request->filled('department')) {
        $query->where('department', $request->department);
    }

    // Designation
    if ($request->filled('designation')) {
        $query->where('designation', $request->designation);
    }

    // Status
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    // Joining Date
    if ($request->filled('joining_date')) {
        $query->whereDate(
            'joining_date',
            $request->joining_date
        );
    }

    // Salary From
    if ($request->filled('salary_from')) {
        $query->where(
            'salary',
            '>=',
            $request->salary_from
        );
    }

    // Salary To
    if ($request->filled('salary_to')) {
        $query->where(
            'salary',
            '<=',
            $request->salary_to
        );
    }

    // Cursor Pagination
    $employees = $query
        ->orderBy('id', 'desc')
        ->cursorPaginate(10)
        ->withQueryString();

    return view(
        'employees.index',
        compact('employees', 'totalEmployees', 'activeEmployees', 'inactiveEmployees', 'departments')
    );
}

 public function createCard($id)
    {
        $employee = Employee::findOrFail($id);

        return view('employees.create-card', compact('employee'));
    }
}
