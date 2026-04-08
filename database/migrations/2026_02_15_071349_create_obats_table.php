<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('obats', function (Blueprint $table) {
            $table->id();
            $table->string('nama_obat');

            $table->foreignId('jenis_id')
                  ->constrained('jenis_obats')
                  ->onDelete('cascade');

            $table->integer('stok')->default(0);

            $table->decimal('harga_beli', 12, 2);
            $table->decimal('harga_jual', 12, 2);

            $table->date('tanggal_kadaluarsa');

            $table->text('informasi_pemakaian');
            $table->text('efek_samping')->nullable();

            $table->string('foto')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('obats');
    }
};

