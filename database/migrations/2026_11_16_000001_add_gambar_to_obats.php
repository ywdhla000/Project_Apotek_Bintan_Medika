<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Kolom foto obat. Path relatif terhadap folder public/ (mis. assets/img/obat/xxx.jpg atau uploads/obat/xxx.jpg).
// Aman dijalankan ulang: kolom hanya dibuat kalau belum ada.
return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('obats', 'gambar')) {
            Schema::table('obats', function (Blueprint $t) {
                $t->string('gambar')->nullable()->after('nama');
            });
        }

        // isi otomatis foto untuk 12 obat bawaan (hanya yang masih kosong)
        $file = database_path('seeders/obat_gambar.json');
        if (is_file($file)) {
            foreach (json_decode(file_get_contents($file), true) as $nama => $path) {
                DB::table('obats')->where('nama', $nama)->whereNull('gambar')->update(['gambar' => $path]);
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('obats', 'gambar')) {
            Schema::table('obats', function (Blueprint $t) { $t->dropColumn('gambar'); });
        }
    }
};
