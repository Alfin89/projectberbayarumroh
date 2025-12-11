<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pakets', function (Blueprint $table) {
            $table->id();
            $table->string('nama_paket');
            $table->enum('jenis_paket', ['umroh', 'haji']);
            $table->decimal('harga', 15, 2);
            $table->string('durasi'); // contoh: "10 Hari 9 Malam"
            $table->date('keberangkatan');
            $table->integer('kuota');
            $table->integer('tersedia');
            $table->text('deskripsi');
            $table->text('fasilitas'); // JSON or text
            $table->string('image')->nullable();
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pakets');
    }
};
