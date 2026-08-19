<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\SalaryController;
use App\Http\Controllers\TestController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/bulk-insert', [EmployeeController::class, 'bulkInsert']);
Route::get('/send-emails', [EmployeeController::class, 'sendEmails']);


Route::get('employee/list', [EmployeeController::class, 'index'])->name('employee.list');
Route::get('/employee/{id}/create-card', [EmployeeController::class, 'createCard'])->name('employee.card.create');

Route::post( '/employees/{employee}/pay-salary', [SalaryController::class, 'pay']
)->name('salary.pay');



Route::get('/redis-test', [TestController::class, 'testRedis']);
