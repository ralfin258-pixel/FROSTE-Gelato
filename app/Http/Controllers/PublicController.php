<?php

namespace App\Http\Controllers;

use App\Models\Gelato;

class PublicController extends Controller
{
    public function beranda()
    {
        return view('pages.home');
    }

    public function gelato()
    {
        $gelatos = Gelato::orderBy('id', 'asc')->get();

        return view('pages.gelato', compact('gelatos'));
    }

    public function detail($id)
    {
        $gelato = Gelato::findOrFail($id);

        return view('pages.detail-gelato', compact('gelato'));
    }

        public function tentang()
    {
        return view('pages.about');
    }

    public function kontak()
    {
        return view('pages.contact');
    }
}