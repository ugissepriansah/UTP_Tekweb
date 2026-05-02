<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Models\Parfum;

class AdminParfumController extends AdminBaseController
{
    public function index()
    {
        if ($redirect = $this->requireAdmin(request())) {
            return $redirect;
        }

        $parfums = Parfum::with('category')->get();
        return view('admin.parfum.index', compact('parfums'));
    }

    public function create()
    {
        if ($redirect = $this->requireAdmin(request())) {
            return $redirect;
        }

        return view('admin.parfum.create');
    }

    public function store(Request $request)
    {
        if ($redirect = $this->requireAdmin($request)) {
            return $redirect;
        }

        $request->validate([
            'nama' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();
        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('parfum', 'public');
        }
        Parfum::create($data);

        return redirect()->route('admin.parfum.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit($id)
    {
        if ($redirect = $this->requireAdmin(request())) {
            return $redirect;
        }

        $parfum = Parfum::findOrFail($id);
        return view('admin.parfum.edit', compact('parfum'));
    }

    public function update(Request $request, $id)
    {
        if ($redirect = $this->requireAdmin($request)) {
            return $redirect;
        }

        $request->validate([
            'nama' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $parfum = Parfum::findOrFail($id);
        $data = $request->all();
        
        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('parfum', 'public');
        }
        
        $parfum->update($data);

        return redirect()->route('admin.parfum.index')->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy($id)
    {
        if ($redirect = $this->requireAdmin(request())) {
            return $redirect;
        }

        $parfum = Parfum::findOrFail($id);
        $parfum->delete();

        return redirect()->route('admin.parfum.index')->with('success', 'Produk berhasil dihapus!');
    }
}
