<?php
namespace App\Http\Controllers;

use App\Models\Obat;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function store(Request $r)
    {
        $r->validate([
            'metode' => 'required|in:COD,QR,TF',
            'resep' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);
        $key = $r->boolean('langsung') ? 'buynow' : 'cart';
        $cart = session($key, []);
        if (!$cart) return back()->withErrors(['cart' => 'Keranjang kosong.']);

        $order = DB::transaction(function () use ($r, $cart) {
            // kunci baris obat supaya stok tidak bisa dibeli dua orang sekaligus
            $obats = Obat::whereIn('id', array_keys($cart))->lockForUpdate()->get()->keyBy('id');
            $total = 0;
            $perlu = false;
            foreach ($cart as $id => $qty) {
                $o = $obats->get($id);
                if (!$o || $o->exp->lt(today()) || $o->stok < $qty) {
                    throw ValidationException::withMessages(['cart' => 'Stok ' . ($o->nama ?? 'obat') . ' tidak cukup. Periksa keranjang Anda.']);
                }
                $total += $o->harga * $qty;      // harga SELALU dari database, bukan dari browser
                $perlu = $perlu || $o->resep;
            }
            if ($perlu && !$r->hasFile('resep')) {
                throw ValidationException::withMessages(['resep' => 'Keranjang berisi obat resep. Unggah foto/PDF resep dokter.']);
            }

            $m = $r->metode;
            $file = $perlu ? $r->file('resep') : null;
            $order = Order::create([
                'user_id' => $r->user()->id, 'total' => $total,
                'status' => in_array($m, ['TF', 'QR']) ? 'Menunggu Pembayaran' : ($perlu ? 'Menunggu Verifikasi' : 'Diproses'),
                'metode' => $m, 'kode' => Order::kode($m), 'antri' => $m === 'COD' ? Order::antri() : null,
                'expired_at' => ['COD' => now()->addDay(), 'QR' => now()->addHour()][$m] ?? null,
                'kode_unik' => $m === 'TF' ? Order::kodeUnik($total) : 0,
                'bayar' => ['QR' => 'QR - Menunggu Pembayaran', 'TF' => 'Transfer - Menunggu Bukti', 'COD' => 'COD - Belum dibayar'][$m],
                'resep_path' => $file?->store('resep', 'local'), 'resep_name' => $file?->getClientOriginalName(),
            ]);
            $order->update(['no' => 'BM-' . str_pad($order->id, 4, '0', STR_PAD_LEFT)]);

            foreach ($cart as $id => $qty) {
                $o = $obats[$id];
                $order->items()->create(['obat_id' => $id, 'nama' => $o->nama, 'qty' => $qty, 'harga' => $o->harga]);
                $o->decrement('stok', $qty);
            }
            return $order;
        });

        session()->forget($key);
        return redirect()->route($order->metode === 'TF' ? 'bukti.show' : 'struk', $order)->with('ok', 'Pesanan berhasil dibuat');
    }

    public function riwayat(Request $r)
    {
        Order::sweep();
        $orders = $r->user()->orders()->with('items', 'proof')->latest()->get();
        return view('riwayat', compact('orders'));
    }

    public function struk(Request $r, Order $order)
    {
        abort_unless($order->user_id === $r->user()->id || $r->user()->isAdmin(), 403);
        Order::sweep();
        $order->refresh()->load('items', 'user', 'proof');
        return view('struk', compact('order'));
    }
}
