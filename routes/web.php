<?php

declare(strict_types=1);

use App\Http\Controllers\Cv\AiTranslateCvController;
use App\Http\Controllers\Cv\RefineCvTextController;
use App\Http\Controllers\Cv\ShowCvEditorController;
use App\Http\Controllers\Cv\ShowCvRefineQuotaController;
use App\Http\Controllers\Cv\ShowLandingController;
use Illuminate\Support\Facades\Route;

// Public Landing / Dashboard Page (Lightweight, Zero-Login, Privacy-First)
Route::get('/', ShowLandingController::class)->name('home');

// Privacy-First CV Editor (100% Client-Side, No Database Storage for User CVs)
Route::get('/editor', ShowCvEditorController::class)->name('cv.editor');

// AI Translation Proxy via Google Gemini (Secured & Rate-Limited)
Route::post('/cv/translate-ai', AiTranslateCvController::class)
    ->middleware('throttle:cv-translate-ai')
    ->name('cv.translate.ai');

// AI CV sentence/paragraph refinement with reviewable suggestions
Route::post('/cv/refine-ai', RefineCvTextController::class)
    ->middleware('throttle:cv-refine-ai')
    ->name('cv.refine-ai');

Route::get('/cv/refine-ai/quota', ShowCvRefineQuotaController::class)
    ->middleware('throttle:cv-refine-quota')
    ->name('cv.refine-ai.quota');

// Redirect rute warisan
Route::redirect('/login', '/editor');
Route::redirect('/register', '/editor');
Route::redirect('/cv/save', '/editor');
Route::redirect('/dashboard', '/');
