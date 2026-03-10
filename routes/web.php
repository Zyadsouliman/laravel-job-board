<?php

use App\Http\Controllers\jobcontroller;
use App\Http\Controllers\Indexcontroller;
use Illuminate\Support\Facades\Route;

Route::get('/', [Indexcontroller::class, "index"]);
Route::get('/about', [Indexcontroller::class, "about"]);
Route::get('/contact', [Indexcontroller::class, "contact"]);

route::get('/job', [jobcontroller::class, "index"]);