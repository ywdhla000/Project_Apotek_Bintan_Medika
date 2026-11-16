<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class ScanController extends Controller
{
    public function index()
    {
        Order::sweep();
        $aktif = Order::with('user')
            ->whereNotIn('status', ['Selesai', 'Hangus', 'Ditolak'])
            ->latest()
            ->get();

        return view('admin.scan', compact('aktif'));
    }

    /** Cari pesanan dari isi QR / nomor pesanan / kode struk / no. antrian. */
    public function cari(Request $r)
    {
        $raw = trim((string) $r->query('q'));

        if ($raw === '') {
            return response()->json([
                'order' => null,
                'message' => 'Kode QR atau nomor pesanan kosong.'
            ], 422);
        }

        // Kumpulkan kemungkinan variasi token dari hasil scan QR (URL, pemisah |, spasi, atau teks langsung)
        $tokens = collect([$raw]);

        if (str_contains($raw, '/')) {
            $path = parse_url($raw, PHP_URL_PATH) ?: $raw;
            foreach (explode('/', trim($path, '/')) as $segment) {
                if ($segment !== '' && !in_array(strtolower($segment), ['pesanan', 'struk', 'admin', 'scan'])) {
                    $tokens->push($segment);
                }
            }
        }

        if (str_contains($raw, '|')) {
            foreach (explode('|', $raw) as $part) {
                $tokens->push($part);
            }
        }

        $kandidat = $tokens
            ->map(fn ($v) => strtoupper(trim((string) $v)))
            ->filter(fn ($v) => $v !== '')
            ->unique()
            ->values();

        $o = Order::with('user')
            ->where(function ($query) use ($kandidat) {
                foreach ($kandidat as $k) {
                    $query->orWhereRaw('UPPER(no) = ?', [$k])
                          ->orWhereRaw('UPPER(kode) = ?', [$k])
                          ->orWhereRaw('UPPER(antri) = ?', [$k]);
                }
            })
            ->first();

        if (!$o) {
            return response()->json([
                'order' => null,
                'message' => 'Pesanan dengan kode "' . $raw . '" tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'order' => method_exists($o, 'toScan') ? $o->toScan() : $o
        ]);
    }
}