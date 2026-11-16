<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Mengubah tabel users bawaan Laravel: email -> identifier (email ATAU No. HP) + kolom role.
return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->renameColumn('email', 'identifier');
        });
        Schema::table('users', function (Blueprint $t) {
            $t->string('role', 20)->default('pembeli')->after('password'); // pembeli | admin
        });
    }
    public function down(): void
    {
        Schema::table('users', function (Blueprint $t) { $t->dropColumn('role'); });
        Schema::table('users', function (Blueprint $t) { $t->renameColumn('identifier', 'email'); });
    }
};
