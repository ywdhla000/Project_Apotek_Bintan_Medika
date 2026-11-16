<?php
namespace App\Http\Controllers;

use App\Models\Obat;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /** 'cart' = keranjang biasa, 'buynow' = mode "Beli langsung" (satu item, keranjang tidak tersentuh). */
    private function key(Request $r): string { return $r->boolean('langsung') ? 'buynow' : 'cart'; }

    public function index(Request $r)
    {
        $langsung = $r->boolean('langsung');
        $cart = session($this->key($r), []);
        if ($langsung && !$cart) return redirect()->route('etalase');

        $obats = Obat::whereIn('id', array_keys($cart))->get()->keyBy('id');
        $lines = [];
        foreach ($cart as $id => $qty) {
            if ($o = $obats->get($id)) $lines[] = ['obat' => $o, 'qty' => $qty];
        }
        $total = collect($lines)->sum(fn ($l) => $l['obat']->harga * $l['qty']);
        $resepNames = collect($lines)->filter(fn ($l) => $l['obat']->resep)->map(fn ($l) => $l['obat']->nama)->implode(', ');
        return view('keranjang', compact('lines', 'total', 'resepNames', 'langsung'));
    }

    public function add(Obat $obat)
    {
        $cart = session('cart', []);
        $q = $cart[$obat->id] ?? 0;
        if ($obat->exp->lt(today()) || $q >= $obat->stok) {
            return response()->json(['ok' => false, 'message' => "Stok {$obat->nama} tidak cukup", 'count' => array_sum($cart)], 422);
        }
        $cart[$obat->id] = $q + 1;
        session(['cart' => $cart]);
        return response()->json(['ok' => true, 'message' => "{$obat->nama} masuk keranjang", 'count' => array_sum($cart)]);
    }

    /** Langsung ke checkout dengan 1 item, tanpa lewat keranjang. */
    public function buyNow(Obat $obat)
    {
        if ($obat->exp->lt(today()) || $obat->stok < 1) {
            return back()->withErrors(['cart' => "Stok {$obat->nama} tidak tersedia."]);
        }
        session(['buynow' => [$obat->id => 1]]);
        return redirect()->route('keranjang', ['langsung' => 1]);
    }

    public function update(Request $r, Obat $obat)
    {
        $key = $this->key($r);
        $cart = session($key, []);
        $q = $cart[$obat->id] ?? 0;
        if ($r->aksi === 'p') {
            if ($q < $obat->stok) $cart[$obat->id] = $q + 1;
            else return back()->withErrors(['cart' => 'Stok tidak cukup']);
        } elseif ($r->aksi === 'm' && $q > 1) {
            $cart[$obat->id] = $q - 1;
        }
        session([$key => $cart]);
        return back();
    }

    public function destroy(Request $r, Obat $obat)
    {
        $key = $this->key($r);
        $cart = session($key, []);
        unset($cart[$obat->id]);
        session([$key => $cart]);
        return back();
    }
}
