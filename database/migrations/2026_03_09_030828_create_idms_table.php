<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('idms', function (Blueprint $table) {
            $table->id();
            $table->year('tahun');
            $table->decimal('indeks_sosial', 5, 2);
            $table->decimal('indeks_ekonomi', 5, 2);
            $table->decimal('indeks_ekologi', 5, 2);
            $table->decimal('nilai_idm', 5, 2)->nullable();
            $table->string('status_desa')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('idms');
    }
};
