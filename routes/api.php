<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Spatie\Rdap\Facades\Rdap;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/domain/{domain_name}', function ($domain_name) {
    $domain = Rdap::domain($domain_name);
    // var_dump($domain);
    return response()->json($domain->all());

    // return response()->json($domain);
});

