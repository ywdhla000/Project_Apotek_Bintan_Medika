<?php
namespace App\Models;

use App\Support\Fmt;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Order extends Model
{
    public const NEXT = ['Diproses' => 'Siap Diambil', 'Siap Diambil' => 'Selesai'];

    protected $fillable = ['no', 'user_id', 'total', 'status', 'metode', 'kode', 'antri', 'bayar', 'expired_at', 'resep_path', 'resep_name', 'kode_unik', 'resep_diverifikasi_oleh', 'resep_diverifikasi_at', 'resep_catatan'];
    protected $casts = ['expired_at' => 'datetime', 'resep_diverifikasi_at' => 'datetime'];

    public function getRouteKeyName(): string { return 'no'; }
    public function user() { return $this->belongsTo(User::class); }
    public function items() { return $this->hasMany(OrderItem::class); }
    public function proof() { return $this->hasOne(PaymentProof::class); }
    public function verifikator() { return $this->belongsTo(User::class, 'resep_diverifikasi_oleh'); }

    /** Nominal yang harus ditransfer = total + kode unik (memudahkan mencocokkan ke mutasi rekening). */
    public function getTotalBayarAttribute(): int { return $this->total + $this->kode_unik; }

    /** Kode unik 11-999 yang belum dipakai pesanan transfer lain yang masih menunggu (nominal akhir tidak kembar). */
    public static function kodeUnik(int $total): int
    {
        $dipakai = static::where('metode', 'TF')->where('status', 'Menunggu Pembayaran')->get(['total', 'kode_unik'])
            ->map(fn ($o) => $o->total + $o->kode_unik)->all();
        do { $k = random_int(11, 999); } while (in_array($total + $k, $dipakai, true));
        return $k;
    }

    /** Dipanggil saat pembayaran QR diterima: dari tombol simulasi ATAU webhook gateway (jalur yang sama). */
    public function tandaiLunasQr(): void
    {
        $this->update(['bayar' => 'QR - Lunas', 'status' => $this->resep_path ? 'Menunggu Verifikasi' : 'Diproses']);
    }

    public function getLunasAttribute(): bool { return str_contains($this->bayar, 'Lunas'); }
    public function next(): ?string { return self::NEXT[$this->status] ?? null; }
    public function itemsText(): string { return $this->items->map(fn ($i) => $i->nama . ' ×' . $i->qty)->implode(', '); }

    public static function kode(string $m): string
    {
        $a = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        do {
            $k = $m . '-' . collect(range(1, 6))->map(fn () => $a[random_int(0, 31)])->implode('');
        } while (static::where('kode', $k)->exists());
        return $k;
    }

    public static function antri(): string
    {
        return 'A' . str_pad(static::where('metode', 'COD')->whereDate('created_at', today())->count() + 1, 3, '0', STR_PAD_LEFT);
    }

    /** Kembalikan stok item pesanan (dipakai saat ditolak / hangus). */
    public function restock(): void
    {
        foreach ($this->items as $i) {
            if ($i->obat_id) Obat::whereKey($i->obat_id)->increment('stok', $i->qty);
        }
    }

    /** COD yang lewat 24 jam & belum lunas -> Hangus, stok kembali. Dijadwalkan tiap menit + dipanggil saat buka struk. */
    public static function sweep(): void
    {
        DB::transaction(function () {
            static::with('items')->whereIn('metode', ['COD', 'QR'])->whereNotNull('expired_at')->where('expired_at', '<', now())
                ->where('bayar', 'not like', '%Lunas%')->whereNotIn('status', ['Selesai', 'Ditolak', 'Hangus'])
                ->lockForUpdate()->get()->each(function (Order $o) {
                    $o->update(['status' => 'Hangus', 'bayar' => $o->metode . ' - Hangus']);
                    $o->restock();
                });
        });
    }

    public function resepIsPdf(): bool { return $this->resep_path && str_ends_with(strtolower($this->resep_path), '.pdf'); }

    /** Data ringkas untuk halaman Scan QR (JSON). */
    public function toScan(): array
    {
        $this->loadMissing('items', 'user');
        return [
            'no' => $this->no, 'pembeli' => $this->user->name,
            'items' => $this->items->map(fn ($i) => ['nama' => $i->nama, 'qty' => $i->qty])->all(),
            'total' => $this->total, 'rp' => Fmt::rp($this->total), 'bayar' => $this->bayar, 'status' => $this->status,
            'metode' => $this->metode, 'lunas' => $this->lunas, 'next' => $this->next(),
            'url_bayar' => route('admin.pesanan.bayar', $this), 'url_status' => route('admin.pesanan.status', $this),
        ];
    }
}
