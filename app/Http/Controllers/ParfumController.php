<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Models\Parfum;
use App\Models\Category;

class ParfumController extends Controller
{
    public function shop(Request $request)
    {
        $search = $request->get('search');

        $query = Parfum::query();

        if ($search) {
            $query->where('nama', 'LIKE', '%' . $search . '%')
                  ->orderByRaw("CASE
                      WHEN nama = ? THEN 1
                      WHEN nama LIKE ? THEN 2
                      ELSE 3
                  END", [$search, $search . '%']);
        } else {
            $query->orderBy('nama');
        }

        $parfums = $query->get();
        $categories = Category::whereNull('parent_id')->with('children')->get();

        return view('shop', compact('parfums', 'categories'));
    }

    public function home()
    {
        $parfums = Parfum::all();
        $categories = Category::whereNull('parent_id')->with('children')->get();
        return view('home', compact('parfums', 'categories'));
    }

    public function addToCart(Request $request, $id)
    {
        $parfum = Parfum::findOrFail($id);
        $validated = $request->validate([
            'size' => 'required|in:30ml,60ml,100ml,150ml',
            'quantity' => 'required|integer|min:1',
        ]);

        $size = $validated['size'];
        $quantity = (int) $validated['quantity'];
        $priceMultipliers = [
            '30ml' => 0.6,
            '60ml' => 1,
            '100ml' => 1.5,
            '150ml' => 2,
        ];
        $price = round($parfum->harga * ($priceMultipliers[$size] ?? 1));
        $cart = session()->get('cart', []);
        $cartKey = $id . '_' . $size;

        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity'] += $quantity;
        } else {
            $cart[$cartKey] = [
                'id' => $parfum->id,
                'nama' => $parfum->nama,
                'size' => $size,
                'harga' => $price,
                'quantity' => $quantity,
                'gambar' => $parfum->gambar,
            ];
        }

        session(['cart' => $cart]);

        return redirect()->back()->with('success', "{$parfum->nama} ({$size}) berhasil ditambahkan ke keranjang.");
    }

    public function cart()
    {
        $cart = session()->get('cart', []);
        $total = collect($cart)->sum(function ($item) {
            return $item['harga'] * $item['quantity'];
        });

        return view('cart', compact('cart', 'total'));
    }
}

    

