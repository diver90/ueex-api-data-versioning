<?php

use App\Http\Controllers\GetCompanyVersionsController;
use App\Http\Controllers\UpsertCompanyController;
use Illuminate\Support\Facades\Route;

Route::post('company', UpsertCompanyController::class);
Route::get('company/{edrpou}/versions', GetCompanyVersionsController::class)
    ->where('edrpou', '.{1,10}');;
