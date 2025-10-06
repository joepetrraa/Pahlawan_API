<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PahlawanController extends Controller
{
    public function index()
    {
        // Ambil URL dari config
        $apiUrl = config('app.indonesia_api_url') . '/api/heroes';

        // Lakukan HTTP GET request
        $response = Http::get($apiUrl);

        // Cek apakah request berhasil
        if ($response->successful()) {
            $heroes = $response->json();
            return view('pahlawan', compact('heroes'));
        }

        // Kalau gagal, return error
        return view('pahlawan')->with('error', 'Gagal mengambil data pahlawan');
    }

    public function cari(Request $request)
    {
        $apiUrl = config('app.indonesia_api_url') . '/api/heroes';
        $nama = $request->input('nama');

        // Request dengan parameter query
        $response = Http::get($apiUrl, [
            'name' => $nama
        ]);

        if ($response->successful()) {
            $heroes = $response->json();
            return view('pahlawan', compact('heroes'));
        }

        return view('pahlawan')->with('error', 'Gagal mencari data pahlawan');
    }
}
