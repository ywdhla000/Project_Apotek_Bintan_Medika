<?php
namespace App\Http\Controllers;

use App\Models\Obat;

class EtalaseController extends Controller
{
    private const KEY = ['Obat bebas' => 'bebas', 'Obat resep' => 'resep', 'Vitamin & suplemen' => 'vitamin',
                         'Alat kesehatan' => 'alat', 'Ibu & anak' => 'ibu', 'Perawatan tubuh' => 'tubuh'];

    public function index()
    {
        $products = Obat::whereDate('exp', '>=', today())->orderBy('id')->get()->map(fn ($o) => [
            'id' => $o->id, 'name' => $o->nama, 'price' => $o->harga, 'stock' => $o->stok,
            'cat' => self::KEY[$o->kategori] ?? 'bebas', 'rx' => $o->resep ? 1 : 0,
            'img' => $o->gambar_url, 'use' => $o->kegunaan, 'dose' => $o->dosis, 'warn' => $o->peringatan,
        ])->values();
        return view('etalase', ['products' => $products, 'cartCount' => array_sum(session('cart', []))]);
    }
}
