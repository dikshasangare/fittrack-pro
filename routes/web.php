<?php

use Illuminate\Support\Facades\Route;


Route::livewire('/', 'splash-screen')->name('splash');


Route::livewire('/auth', 'auth.auth-screen')->name('auth');


// Home Screen — Protected dashboard
Route::livewire('/home', 'home.home-screen')->name('home')->middleware('auth');

Route::post('/logout', function () {
    auth()->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect()->route('splash');
})->name('logout');
