<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Redis;
use App\Models\Employee;
use Illuminate\Http\Request;

class TestController extends Controller
{
    public function testRedis()
{
     $employees = Employee::all();
     return response()->json($employees);

    // Redis me save

}
}
