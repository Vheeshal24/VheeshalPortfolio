<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;

Route::get('/', function () {
    return view('pages.home');
})->name('home');

Route::view('/about', 'pages.about')->name('about');
Route::view('/projects', 'pages.projects')->name('projects');
Route::view('/resume', 'pages.resume')->name('resume');
Route::get('/assets/profile', [PortfolioController::class, 'profileImage'])->name('asset.profile');
Route::get('/resume/preview', [PortfolioController::class, 'resumePreview'])->name('resume.preview');
Route::get('/resume/download', [PortfolioController::class, 'resumeDownload'])->name('resume.download');

Route::view('/contact', 'pages.contact')->name('contact');
Route::post('/contact', [PortfolioController::class, 'submitContact'])->middleware('throttle:10,1')->name('contact.submit');
