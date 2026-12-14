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
        Schema::create('pengembalian', function (Blueprint $table) {
            $table->id('id_pengembalian');

            $table->foreignId('id_detail')
            ->unique()
            ->constrained('detail_peminjaman', 'id_detail')
            ->cascadeOnUpdate()
            ->restrictOnDelete();

            $table->foreignId('id_petugas')
            ->constrained('petugas', 'id_petugas')
            ->cascadeOnUpdate()
            ->restrictOnDelete();

            $table->date('tgl_pengembalian');

            $table->decimal('denda', 10, 2)->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengembalian');
    }
};
