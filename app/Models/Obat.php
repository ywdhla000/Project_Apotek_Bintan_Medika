<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    public const KATEGORI = ['Obat bebas', 'Obat resep', 'Vitamin & suplemen', 'Alat kesehatan', 'Ibu & anak', 'Perawatan tubuh'];

    protected $fillable = ['nama', 'gambar', 'kategori', 'harga', 'stok', 'exp', 'supplier_id', 'resep', 'kegunaan', 'dosis', 'peringatan'];
    protected $casts = ['exp' => 'date', 'resep' => 'boolean'];

    public function getGambarUrlAttribute(): ?string { return $this->gambar ? asset($this->gambar) : null; }

    public function supplier() { return $this->belongsTo(Supplier::class); }

    /** Peringatan stok menipis (<=10) & kadaluarsa dalam 90 hari. */
    public static function alerts(): array
    {
        $lim = now()->addDays(90);
        $a = [];
        foreach (static::orderBy('nama')->get() as $o) {
            if ($o->stok <= 10) $a[] = "Stok menipis: {$o->nama} ({$o->stok})";
            if ($o->exp->lte($lim)) $a[] = "Kadaluarsa dekat: {$o->nama} ({$o->exp->format('Y-m-d')})";
        }
        return $a;
    }
}
