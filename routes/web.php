<?php

use App\Http\Controllers\jobcontroller;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

route::get('/job', [jobcontroller::class, "index"]);