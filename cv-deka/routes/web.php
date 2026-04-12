<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/cv', function () {
    return view('cv');
});

Route::post('/cv-action', function (Request $request) {
    $nama = $request->input('name');
    return response()->json([
        'status' => 'success',
        'message' => "Halo $nama, data CV berhasil diproses melalui AJAX!"
    ], 200);
});