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
        Schema::create('data_plants', function (Blueprint $table) {
            $table->id();
            $table->string('penulis');
            $table->string('emailpenulis');
            $table->string('kontakpenulis');
            $table->string('namatanaman');
            $table->string('namalatin');
            $table->string('klasifikasi');
            $table->string('kategori');
            $table->string('gambar');
            $table->string('habitat');
            $table->string('lokasi');
            $table->longText('description');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_plants');
    }
};
