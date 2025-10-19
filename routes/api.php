<?php
use Illuminate\Support\Facades\Route;

Route::get('/hello', function () {
    return response()->json(['msg' => 'Hello from API']);
});
