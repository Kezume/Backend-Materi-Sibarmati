<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Api\StudentController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });

// Endpoint READ: GET http://localhost:8000/api/students
Route::get('/students', [StudentController::class, 'index']);
// Endpoint CREATE: POST http://localhost:8000/api/students
Route::post('/students', [StudentController::class, 'store']);
// Endpoint UPDATE: PUT http://localhost:8000/api/students/{id}
Route::put('/students/{id}', [StudentController::class, 'update']);
// Endpoint DELETE: DELETE http://localhost:8000/api/students/{id}
Route::delete('/students/{id}', [StudentController::class, 'destroy']);
