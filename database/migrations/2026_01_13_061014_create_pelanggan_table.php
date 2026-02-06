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
        Schema::create('pelanggan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pelanggan');
            $table->string('email')->unique();
            $table->string('katakunci');
            $table->string('no_telp');
            for ($i = 1; $i <= 3; $i++) {
                $table->text("alamat$i")->nullable();
                $table->string("kota$i")->nullable();
                $table->string("propinsi$i")->nullable();
                $table->string("kodepos$i")->nullable();
            }
            $table->string('foto')->nullable();
            $table->string('url_ktp')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pelanggan');
    }
};
