<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $r)
    {
        $tab = in_array($r->tab, ['wait', 'ok', 'bad', 'none']) ? $r->tab : 'wait';
        $all = Order::with('user', 'items', 'proof.pemeriksa')->where('metode', 'TF')->latest()->get();
        $st = fn ($o) => $o->proof->state ?? 'none';
        $counts = collect(['wait', 'ok', 'bad', 'none'])->mapWithKeys(fn ($k) => [$k => $all->filter(fn ($o) => $st($o) === $k)->count()]);
        return view('admin.konfirmasi', ['rows' => $all->filter(fn ($o) => $st($o) === $tab)->values(), 'tab' => $tab, 'counts' => $counts]);
    }

    public function decide(Request $r, Order $order)
    {
        $p = $order->proof;
        if (!$p || $p->state !== 'wait') return back()->withErrors(['x' => 'Bukti ini sudah diproses.']);
        $r->validate(['aksi' => 'required|in:ok,tolak', 'alasan' => 'required_if:aksi,tolak|nullable|string|max:255'], ['alasan.required_if' => 'Isi alasan penolakan']);
        if ($r->aksi === 'tolak') {
            $p->update(['state' => 'bad', 'alasan' => $r->alasan, 'dikonfirmasi_oleh' => $r->user()->id]);
            $order->update(['bayar' => 'Transfer - Bukti ditolak']);
            return redirect()->route('admin.konfirmasi', ['tab' => 'bad'])->with('ok', 'Bukti ditolak, pembeli diminta unggah ulang');
        }
        $p->update(['state' => 'ok', 'dikonfirmasi_at' => now(), 'dikonfirmasi_oleh' => $r->user()->id]);
        $order->update(['bayar' => 'Transfer - Lunas', 'status' => $order->resep_path ? 'Menunggu Verifikasi' : 'Diproses']);
        return redirect()->route('admin.konfirmasi', ['tab' => 'ok'])->with('ok', 'Pembayaran dikonfirmasi');
    }
}
