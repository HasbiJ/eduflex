<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_classes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('tingkat');
            $table->string('jurusan')->nullable();
            $table->foreignId('wali_kelas_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('tahun_ajaran');
            $table->timestamps();
            $table->unique(['name', 'tahun_ajaran']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_classes');
    }
};
