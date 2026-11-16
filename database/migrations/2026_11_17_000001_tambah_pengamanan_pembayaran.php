<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Kode unik transfer, hash bukti (deteksi duplikat), dan jejak audit (siapa memeriksa resep / bukti). Aman dijalankan ulang.
return new class extends Migration {
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $t) {
            if (!Schema::hasColumn('orders', 'kode_unik')) $t->unsignedSmallInteger('kode_unik')->default(0)->after('total');
            if (!Schema::hasColumn('orders', 'resep_diverifikasi_oleh')) $t->foreignId('resep_diverifikasi_oleh')->nullable()->constrained('users')->nullOnDelete();
            if (!Schema::hasColumn('orders', 'resep_diverifikasi_at')) $t->timestamp('resep_diverifikasi_at')->nullable();
            if (!Schema::hasColumn('orders', 'resep_catatan')) $t->string('resep_catatan')->nullable();
        });
        Schema::table('payment_proofs', function (Blueprint $t) {
            if (!Schema::hasColumn('payment_proofs', 'file_hash')) $t->string('file_hash', 64)->nullable()->index();
            if (!Schema::hasColumn('payment_proofs', 'dikonfirmasi_oleh')) $t->foreignId('dikonfirmasi_oleh')->nullable()->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('payment_proofs', function (Blueprint $t) {
            if (Schema::hasColumn('payment_proofs', 'dikonfirmasi_oleh')) { $t->dropConstrainedForeignId('dikonfirmasi_oleh'); }
            if (Schema::hasColumn('payment_proofs', 'file_hash')) { $t->dropColumn('file_hash'); }
        });
        Schema::table('orders', function (Blueprint $t) {
            if (Schema::hasColumn('orders', 'resep_diverifikasi_oleh')) { $t->dropConstrainedForeignId('resep_diverifikasi_oleh'); }
            foreach (['resep_diverifikasi_at', 'resep_catatan', 'kode_unik'] as $c) if (Schema::hasColumn('orders', $c)) $t->dropColumn($c);
        });
    }
};
