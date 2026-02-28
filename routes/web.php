<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('welcome', ['isAdmin' => session('is_admin', false)]);
});

Route::get('/admin', function () {
    if (session('is_admin')) {
        return redirect('/');
    }
    return view('admin-login');
});

Route::post('/admin/login', function (Request $request) {
    if ($request->password === 'maria2026') {
        $request->session()->put('is_admin', true);
        return redirect('/');
    }
    return back()->with('error', 'Incorrect password.');
});

Route::post('/admin/logout', function (Request $request) {
    $request->session()->forget('is_admin');
    return redirect('/');
});
