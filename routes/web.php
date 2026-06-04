<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/welcome', function () {
    return view('welcome');
})->name('welcome');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/about/{member}', function (string $member) {
    return view('about', ['member' => $member]);
})->where('member', '[A-Za-z0-9\-]+')->name('about.member');

Route::get('/project', function () {
    return view('project');
})->name('project');

Route::get('/clickedproject/{person}', function (string $person) {
    return view('clickedproject', ['person' => $person]);
})->where('person', '[A-Za-z0-9\-]+')->name('clickedproject');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
