<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/about', 'about')->name('about');
Route::view('/expertise', 'expertise.index')->name('expertise');
Route::view('/expertise/government-affairs', 'expertise.government-affairs')->name('expertise.government-affairs');
Route::view('/expertise/due-diligence', 'expertise.due-diligence')->name('expertise.due-diligence');
Route::view('/expertise/market-entry', 'expertise.market-entry')->name('expertise.market-entry');
Route::view('/expertise/implementation-coordination', 'expertise.implementation-coordination')->name('expertise.implementation-coordination');
Route::view('/sectors', 'sectors')->name('sectors');
Route::view('/solutions', 'solutions')->name('solutions');
Route::view('/contact', 'contact')->name('contact');
Route::view('/legal-notice', 'legal-notice')->name('legal-notice');
Route::view('/privacy-policy', 'privacy-policy')->name('privacy-policy');
