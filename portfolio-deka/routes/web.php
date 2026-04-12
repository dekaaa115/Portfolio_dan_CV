<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\PortfolioController;

Route::get('/', [PortfolioController::class, 'index']);

Route::post('/send-message', [PortfolioController::class, 'sendMessage'])->name('send.message');

Route::post('/kirim-pesan', function (Request $request) {
    $nama = $request->input('name');
    
    return response()->json([
        'status' => 'success',
        'message' => "Terima kasih $nama, pesan AJAX kamu berhasil diterima oleh Laravel!"
    ], 200);
});