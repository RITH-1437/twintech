<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('password/reset/{token}', function (Illuminate\Http\Request $request, string $token) {
    $frontend = config('app.frontend_url', 'http://localhost:3000');
    $email = $request->query('email');

    return redirect()->away($frontend.'/reset-password?token='.urlencode($token).($email ? '&email='.urlencode($email) : ''));
})->name('password.reset');
