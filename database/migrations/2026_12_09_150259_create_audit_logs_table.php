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
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->string('user'); // Nama Admin/Operator
            $table->string('role'); // Role (admin/operator)
            $table->string('action'); // CREATE, UPDATE, DELETE
            $table->string('module'); // Course, Participant, Enrollment
            $table->integer('record_id'); // ID data yang diubah
            $table->text('description')->nullable(); // Deskripsi aktivitas
            $table->ipAddress('ip_address'); // IP Address
            $table->timestamps(); // Otomatis membuat created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};