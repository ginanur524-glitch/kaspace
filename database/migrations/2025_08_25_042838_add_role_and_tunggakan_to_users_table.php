<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'jabatan')) {
                $table->enum('jabatan', ['Admin','Siswa'])->default('Siswa')->after('password');
            }
            if (!Schema::hasColumn('users', 'is_tunggakan')) {
                $table->boolean('is_tunggakan')->default(false)->after('jabatan');
            }
            if (!Schema::hasColumn('users', 'jumlah_tunggakan')) {
                $table->integer('jumlah_tunggakan')->default(0)->after('is_tunggakan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'jumlah_tunggakan')) $table->dropColumn('jumlah_tunggakan');
            if (Schema::hasColumn('users', 'is_tunggakan')) $table->dropColumn('is_tunggakan');
            if (Schema::hasColumn('users', 'jabatan')) $table->dropColumn('jabatan');
        });
    }
};
