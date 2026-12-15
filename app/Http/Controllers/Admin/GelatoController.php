<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gelato;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GelatoController extends Controller
{
    public function index()
    {
        $gelatos = Gelato::latest()->get();

        return view('admin.gelatos.index', compact('gelatos'));
    }

    public function create()
    {
        return view('admin.gelatos.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'nama_gelato' => 'required|string|max:255',
            'komposisi' => 'required|string',
            'harga' => 'required|numeric|min:0',
            'kategori' => 'required|string|max:100',
        ]);

        $validated['gambar'] = $request->file('gambar')
            ->store('gelatos', 'public');

        Gelato::create($validated);

        return redirect()->route('admin.gelatos.index')
            ->with('success', 'Gelato berhasil ditambahkan.');
    }

    public function show(Gelato $gelato)
    {
        return redirect()->route('admin.gelatos.index');
    }

    public function edit(Gelato $gelato)
    {
        return view('admin.gelatos.edit', compact('gelato'));
    }

    public function update(Request $request, Gelato $gelato)
    {
        $validated = $request->validate([
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'nama_gelato' => 'required|string|max:255',
            'komposisi' => 'required|string',
            'harga' => 'required|numeric|min:0',
            'kategori' => 'required|string|max:100',
        ]);

        if ($request->hasFile('gambar')) {
            if ($gelato->gambar) {
                Storage::disk('public')->delete($gelato->gambar);
            }

            $validated['gambar'] = $request->file('gambar')
                ->store('gelatos', 'public');
        }

        $gelato->update($validated);

        return redirect()->route('admin.gelatos.index')
            ->with('success', 'Gelato berhasil diperbarui.');
    }

    public function destroy(Gelato $gelato)
    {
        if ($gelato->gambar) {
            Storage::disk('public')->delete($gelato->gambar);
        }

        $gelato->delete();

        return redirect()->route('admin.gelatos.index')
            ->with('success', 'Gelato berhasil dihapus.');
    }
}
