<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\PaymentProof;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BuktiController extends Controller
{
    public const BANKS = ['BRI', 'BCA', 'BNI', 'Mandiri', 'BSI', 'Dompet digital', 'Lainnya'];

    private function own(Request $r, Order $o): void
    {
        abort_unless($o->user_id === $r->user()->id && $o->metode === 'TF', 403);
    }

    public function show(Request $r, Order $order)
    {
        $this->own($r, $order);
        $order->load('proof');
        return view('bukti_transfer', ['order' => $order, 'banks' => self::BANKS]);
    }

    public function store(Request $r, Order $order)
    {
        $this->own($r, $order);
        $proof = $order->proof;
        if ($proof && $proof->state !== 'bad') return back()->withErrors(['bukti' => 'Bukti sudah dikirim dan sedang diproses.']);

        $d = $r->validate([
            'pengirim' => 'required|string|max:100',
            'bank' => 'required|in:' . implode(',', self::BANKS),
            'bukti' => 'required|file|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'pengirim.required' => 'Isi nama pemilik rekening pengirim.',
            'bukti.required' => 'Pilih foto bukti transfer dulu.',
            'bukti.mimes' => 'File harus berupa gambar (JPG atau PNG).',
            'bukti.max' => 'Ukuran file lebih dari 5 MB.',
        ]);

        // satu foto tidak boleh dipakai untuk dua pesanan berbeda
        $hash = hash_file('sha256', $r->file('bukti')->getRealPath());
        if (PaymentProof::where('file_hash', $hash)->where('order_id', '!=', $order->id)->exists()) {
            return back()->withErrors(['bukti' => 'Foto ini sudah pernah dipakai pada pesanan lain. Unggah bukti transfer yang sesuai dengan pesanan ini.']);
        }

        $path = $r->file('bukti')->store('bukti', 'local');
        if ($proof) Storage::disk('local')->delete($proof->path);
        PaymentProof::updateOrCreate(['order_id' => $order->id], [
            'path' => $path, 'pengirim' => $d['pengirim'], 'bank' => $d['bank'],
            'state' => 'wait', 'alasan' => null, 'dikonfirmasi_at' => null, 'file_hash' => $hash, 'dikonfirmasi_oleh' => null,
        ]);
        $order->update(['bayar' => 'Transfer - Menunggu Konfirmasi']);
        return redirect()->route('bukti.show', $order)->with('ok', 'Bukti transfer terkirim');
    }
}
