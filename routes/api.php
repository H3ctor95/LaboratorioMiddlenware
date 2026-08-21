<?php

use App\Http\Controllers\AcademicController;
use Illuminate\Support\Facades\Route;

Route::get('/academic/courses', [AcademicController::class, 'index'])
    ->middleware([
        'trace',
        'client.key',
        'measure.time',
    ]);