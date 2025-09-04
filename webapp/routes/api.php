<?php

use App\Http\Controllers\User\ApiQuestionController;
use App\Http\Controllers\api\ApiApiUserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
  return $request->user();
});

// Route::apiResource('questions', ApiQuestionController::class);
Route::get('questions', [ApiQuestionController::class, 'index']);
Route::get('questions/{id}', [ApiQuestionController::class, 'search']);

// Route::get('users', [ApiApiUserController::class, 'index']);

Route::get('reportAnswers', [ApiQuestionController::class, 'getReportedAnswer']);
Route::get('reportAnswers/{id}', [ApiQuestionController::class, 'searchReportAnswers']);
Route::get('reportAnswers/{id}/delete', [ApiQuestionController::class, 'deleteReportAnswers']);

Route::get('answers', [ApiQuestionController::class, 'getAnswers']);
Route::get('answers/{id}', [ApiQuestionController::class, 'searchAnswers']);
Route::get('answers/{id}/delete', [ApiQuestionController::class, 'deleteAnswers']);


Route::get('users', [ApiQuestionController::class, 'getUsers']);
Route::get('users/{id}', [ApiQuestionController::class, 'searchUsers']);
Route::get('users/{id}/delete', [ApiQuestionController::class, 'deleteUsers']);