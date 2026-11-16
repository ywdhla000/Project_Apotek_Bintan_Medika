<?php
namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Facades\Storage;

/** Resep & bukti transfer disimpan di disk PRIVATE; hanya pemilik pesanan atau admin yang boleh membuka. */
class FileController extends Controller
{
    public function resep(Order $order) { return $this->send($order, $order->resep_path); }
    public function bukti(Order $order) { return $this->send($order, $order->proof?->path); }

    private function send(Order $order, ?string $path)
    {
        abort_unless(auth()->user()->isAdmin() || $order->user_id === auth()->id(), 403);
        abort_unless($path && Storage::disk('local')->exists($path), 404);
        return response()->file(Storage::disk('local')->path($path));
    }
}
