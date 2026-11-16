<?php
namespace App\Support;

class Fmt
{
    public static function rp($n): string { return 'Rp ' . number_format((float) $n, 0, ',', '.'); }

    public static function pill(string $s): string
    {
        $c = ['Menunggu Verifikasi' => 'pill--wait', 'Menunggu Pembayaran' => 'pill--wait', 'Ditolak' => 'pill--bad',
              'Hangus' => 'pill--bad', 'Diproses' => 'pill--ok', 'Siap Diambil' => 'pill--ok', 'Selesai' => 'pill--ok'][$s] ?? '';
        return '<span class="pill ' . $c . '">' . e($s) . '</span>';
    }

    public static function waktu($t): string { return $t ? $t->translatedFormat('j M Y, H:i') : '-'; }
}
