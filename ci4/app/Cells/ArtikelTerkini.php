<?php

namespace App\Cells;

use App\Models\ArtikelModel;

class ArtikelTerkini
{
    public function render()
    {
        $model = new ArtikelModel();
        // Ambil 5 artikel terbaru, pastikan kolom artikel.created_at sudah ada di DB
        $artikel = $model->orderBy('artikel.created_at', 'DESC')->limit(5)->findAll();

        return view('components/artikel_terkini', ['artikel' => $artikel]);
    }
}