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
        Schema::create('students', function (Blueprint $table) {
            $table->id(); // bigint PK
            $table->string('nis')->unique();
            $table->string('nama');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->date('tanggal_lahir');
            $table->foreignId('major_id')
                  ->constrained('majors')
                  ->onDelete('cascade');
            $table->foreignId('classroom_id')
                  ->constrained('classrooms')
                  ->onDelete('cascade');
            $table->text('alamat');
            $table->string('no_hp');
            $table->enum('status', ['aktif', 'lulus', 'pindah', 'keluar']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
