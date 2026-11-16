<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('suppliers', function (Blueprint $t) {
            $t->id();
            $t->string('nama');
            $t->string('kontak');
            $t->string('alamat');
            $t->timestamps();
        });

        Schema::create('obats', function (Blueprint $table) {
          $table->id();
          $table->string('nama');
          $table->string('kategori');
          $table->integer('harga');
          $table->integer('stok');
          $table->date('exp');
          $table->foreignId('supplier_id')->constrained('suppliers');
          $table->boolean('resep')->default(false);
          $table->string('gambar')->nullable(); // <-- Tambahkan baris ini
          $table->text('kegunaan')->nullable();
          $table->text('dosis')->nullable();
          $table->text('peringatan')->nullable();
          $table->timestamps();
        });
        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->string('no')->nullable()->unique();          // BM-0001
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->unsignedInteger('total');
            $t->string('status');                             // Menunggu Pembayaran/Verifikasi, Diproses, Siap Diambil, Selesai, Ditolak, Hangus
            $t->string('metode', 5);                          // COD | QR | TF
            $t->string('kode')->unique();                     // COD-XXXXXX
            $t->string('antri', 10)->nullable();              // A001 (khusus COD)
            $t->string('bayar');                              // teks status pembayaran
            $t->timestamp('expired_at')->nullable();          // batas 24 jam COD
            $t->string('resep_path')->nullable();             // file resep (disk private)
            $t->string('resep_name')->nullable();
            $t->timestamps();
            $t->index(['metode', 'created_at']);
        });

        Schema::create('order_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->foreignId('obat_id')->nullable()->constrained('obats')->nullOnDelete();
            $t->string('nama');                               // snapshot
            $t->unsignedInteger('qty');
            $t->unsignedInteger('harga');                     // snapshot
        });

        Schema::create('payment_proofs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->unique()->constrained()->cascadeOnDelete();
            $t->string('path');
            $t->string('pengirim');
            $t->string('bank');
            $t->string('state', 10)->default('wait');         // wait | ok | bad
            $t->string('alasan')->nullable();
            $t->timestamp('dikonfirmasi_at')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('payment_proofs');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('obats');
        Schema::dropIfExists('suppliers');
    }
};
