<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('Profile');
})->name('profile.index');

Route::post('/store', function (Request $request) {
    $profiles = session('profiles', []);
    $profiles[] = $request->all();
    session(['profiles' => $profiles]);
    return redirect()->route('profile.index');
})->name('profile.store');

Route::get('/clear', function () {
    $profiles = session('profiles', []);

    
    $filtered = array_filter($profiles, function ($profile) {
        return empty($profile['fname']) && empty($profile['lname']);
    });

    
    session(['profiles' => $filtered]);

    return redirect()->route('profile.index');
})->name('profile.clear');

Route::post('/delete-all', function () {
    session()->forget('profiles');
    return redirect()->route('profile.index');
})->name('profile.deleteAll');


