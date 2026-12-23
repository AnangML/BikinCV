<?php

declare(strict_types=1);

use App\Http\Controllers\Cv\AiTranslateCvController;
use App\Http\Controllers\Cv\RefineCvTextController;
use App\Http\Controllers\Cv\ShowCvEditorController;
use App\Http\Controllers\Cv\ShowCvRefineQuotaController;
use Illuminate\Support\Facades\Route;

// Privacy-First CV Editor (100% Client-Side, No Database Storage for User CVs)
Route::get('/', ShowCvEditorController::class)->name('cv.editor');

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

// Redirect rute warisan langsung ke editor utama
Route::redirect('/login', '/');
Route::redirect('/register', '/');
Route::redirect('/dashboard', '/');
Route::redirect('/cv/save', '/');
