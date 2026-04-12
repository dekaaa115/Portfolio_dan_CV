<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        return view('portfolio');
    }

    public function sendMessage(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'pesan' => 'required|string',
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Terima kasih ' . $validated['nama'] . ', pesan kamu berhasil terkirim melalui AJAX!'
        ]);
    }
}