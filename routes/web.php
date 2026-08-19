<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\SalaryController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\AiVoiceController;



use Illuminate\Support\Facades\Http;

Route::get('/test-groq-models', function () {

    $response = Http::withToken(env('GROQ_API_KEY'))
        ->get('https://api.groq.com/openai/v1/models');

    return response()->json([
        'status' => $response->status(),
        'body' => $response->json(),
        'raw' => $response->body(),
    ]);
});


Route::get('/', function () {
    return view('welcome');
});




Route::get('/bulk-insert', [EmployeeController::class, 'bulkInsert']);
Route::get('/send-emails', [EmployeeController::class, 'sendEmails']);


Route::get('employee/list', [EmployeeController::class, 'index'])->name('employee.list');
Route::get('/employee/{id}/create-card', [EmployeeController::class, 'createCard'])->name('employee.card.create');

Route::post( '/employees/{employee}/pay-salary', [SalaryController::class, 'pay']
)->name('salary.pay');

Route::get('/ai-voice', [AiVoiceController::class, 'index']);
Route::post('/ai/chat', [AiVoiceController::class, 'chat'])->name('ai.chat');





Route::get('/redis-test', [TestController::class, 'testRedis']);
