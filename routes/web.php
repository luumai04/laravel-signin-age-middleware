<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

/* Commit 1 */
Route::get('/signin', [AuthController::class, 'signIn']);
Route::post('/signin', [AuthController::class, 'checkSignIn']);

/* Commit 2 */
Route::get('/age', function () {
    return view('age');
});

Route::post('/age', function (\Illuminate\Http\Request $request) {
    session(['age' => $request->age]);
    return redirect('/protected');
});

Route::get('/protected', function () {
    return "Đủ tuổi - Truy cập thành công!";
})->middleware('checkAge');
