<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentProof extends Model
{
    protected $fillable = ['order_id', 'path', 'pengirim', 'bank', 'state', 'alasan', 'dikonfirmasi_at', 'file_hash', 'dikonfirmasi_oleh'];
    protected $casts = ['dikonfirmasi_at' => 'datetime'];
    public function pemeriksa() { return $this->belongsTo(User::class, 'dikonfirmasi_oleh'); }
    public function order() { return $this->belongsTo(Order::class); }
}
