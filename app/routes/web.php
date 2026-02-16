<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Applicant;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/check', function (Request $request) {
    $applicant = Applicant::where('name', $request->name)->first();
    return view('welcome', compact('applicant'));
});
