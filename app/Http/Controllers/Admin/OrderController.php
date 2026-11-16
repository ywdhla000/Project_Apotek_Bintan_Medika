<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        Order::sweep();
        return view('admin.pesanan', ['orders' => Order::with('user', 'items', 'proof', 'verifikator')->latest()->get()]);
    }

    public function verifikasi(Request $r, Order $order)
    {
        $r->validate(['aksi' => 'required|in:setuju,tolak', 'cek' => 'nullable|array', 'cek.*' => 'in:identitas,dokter,tanggal,obat', 'catatan' => 'nullable|string|max:255']);
        if ($order->status !== 'Menunggu Verifikasi') return back()->withErrors(['x' => 'Pesanan ini tidak sedang menunggu verifikasi resep.']);
        if ($r->aksi === 'setuju' && count(array_unique($r->input('cek', []))) < 4) {
            return back()->withErrors(['x' => 'Centang semua poin pemeriksaan resep sebelum menyetujui.']);
        }
        if ($r->aksi === 'tolak' && trim((string) $r->catatan) === '') {
            return back()->withErrors(['x' => 'Isi alasan penolakan resep.']);
        }
        DB::transaction(function () use ($r, $order) {
            $audit = ['resep_diverifikasi_oleh' => $r->user()->id, 'resep_diverifikasi_at' => now(), 'resep_catatan' => $r->catatan];
            if ($r->aksi === 'tolak') {
                $order->update($audit + ['status' => 'Ditolak']);
                $order->load('items')->restock();
            } else {
                $order->update($audit + ['status' => 'Diproses']);
            }
        });
        return back()->with('ok', 'Resep ' . ($r->aksi === 'tolak' ? 'ditolak, stok dikembalikan' : 'disetujui'));
    }

    public function status(Request $r, Order $order)
    {
        $n = $order->next();
        abort_unless($n, 422, 'Status tidak bisa dimajukan.');
        $upd = ['status' => $n];
        if ($n === 'Selesai' && $order->metode === 'COD') $upd['bayar'] = 'COD - Lunas';
        $order->update($upd);
        return $r->wantsJson() ? response()->json($order->fresh()->toScan()) : back()->with('ok', 'Status diperbarui');
    }

    public function bayar(Request $r, Order $order)
    {
        abort_unless($order->metode === 'COD' && !$order->lunas && $order->next(), 422, 'Pembayaran tidak bisa dicatat.');
        $order->update(['bayar' => 'COD - Lunas']);
        return $r->wantsJson() ? response()->json($order->fresh()->toScan()) : back()->with('ok', 'Pembayaran dicatat');
    }
}
