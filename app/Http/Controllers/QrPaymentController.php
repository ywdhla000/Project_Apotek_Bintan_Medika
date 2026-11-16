<?php
namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class QrPaymentController extends Controller
{
    /** Tombol "simulasi bayar" (hanya aktif jika BM_QR_SIMULASI=true). Memanggil jalur lunas yang sama dengan webhook. */
    public function simulasi(Request $r, Order $order)
    {
        abort_unless(config('bintan.qr_simulasi'), 404);
        abort_unless($order->user_id === $r->user()->id && $order->metode === 'QR', 403);
        Order::sweep();
        $order->refresh();
        if ($order->status !== 'Menunggu Pembayaran' || $order->lunas) {
            return back()->withErrors(['x' => 'Pesanan ini tidak bisa dibayar (sudah dibayar atau sudah kedaluwarsa).']);
        }
        $order->tandaiLunasQr();
        return back()->with('ok', 'Pembayaran QR (simulasi) diterima');
    }

    /**
     * Kerangka webhook payment gateway. Body JSON: {"order_no":"BM-0001","status":"paid","amount":38000}
     * Header X-Signature = HMAC-SHA256(body mentah, BM_WEBHOOK_SECRET). Sesuaikan format dengan gateway yang dipakai
     * (Midtrans/Xendit punya format tanda tangan sendiri).
     */
    public function webhook(Request $r)
    {
        $secret = config('bintan.webhook_secret');
        abort_if(!$secret, 503, 'Webhook belum dikonfigurasi.');
        abort_unless(hash_equals(hash_hmac('sha256', $r->getContent(), $secret), (string) $r->header('X-Signature')), 401);

        $o = Order::where('no', $r->input('order_no'))->where('metode', 'QR')->first();
        abort_unless($o, 404);
        if ($r->input('status') === 'paid') {
            if ((int) $r->input('amount') !== $o->total) {
                Log::warning('Webhook QR: nominal tidak cocok', ['order' => $o->no]);
            } elseif ($o->status === 'Menunggu Pembayaran') {   // idempoten: panggilan ulang diabaikan
                $o->tandaiLunasQr();
            } elseif (!$o->lunas) {
                Log::warning('Webhook QR: bayar masuk tetapi pesanan sudah ' . $o->status . ' (perlu ditangani manual)', ['order' => $o->no]);
            }
        }
        return response()->json(['ok' => true]);
    }
}
