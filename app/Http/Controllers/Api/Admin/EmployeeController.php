<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Employee;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $employees = Employee::query()

            ->when($request->search, function ($query, $search) {

                $query->where(function ($q) use ($search) {

                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('department', 'like', "%{$search}%")
                        ->orWhere('designation', 'like', "%{$search}%");
                });

            })

            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })

            ->latest()
            ->paginate(10);

        return response()->json([
            'status' => true,
            'message' => 'Employees fetched successfully',
            'data' => $employees
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
          $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:employees,email',
            'phone' => 'nullable|string|max:20',
            'department' => 'required|string|max:100',
            'designation' => 'required|string|max:100',
            'salary' => 'nullable|numeric|min:0',
            'joining_date' => 'nullable|date',
            'status' => 'required|in:active,inactive',
        ]);

        $employee = Employee::create($validated);
        return response()->json([
            'status' => true,
            'message' => 'Employee created successfully',
            'data' => $employee
        ], 201);
    }

    /**
     * Display the specified resource.
     */
      public function show(Employee $employee)
    {
        return response()->json([
            'status' => true,
            'message' => 'Employee fetched successfully',
            'data' => $employee
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([

            'name' => 'required|string|max:100',

            'email' => [
                'required',
                'email',
                Rule::unique('employees', 'email')
                    ->ignore($employee->id)
            ],

            'phone' => 'nullable|string|max:20',
            'department' => 'required|string|max:100',
            'designation' => 'required|string|max:100',
            'salary' => 'nullable|numeric|min:0',
            'joining_date' => 'nullable|date',
            'status' => 'required|in:active,inactive',
        ]);

        $employee->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Employee updated successfully',
            'data' => $employee->fresh()
        ]);
    }





    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee)
    {
        $employee->delete();

        return response()->json([
            'status' => true,
            'message' => 'Employee deleted successfully'
        ]);
    }



}
