<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('dojos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
            $table->string('nama_dojo', 120);
            $table->text('alamat');
            $table->string('hari_latihan', 80);
            $table->string('jam_latihan', 50);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('belts', function (Blueprint $table) {
            $table->id();
            $table->string('nama_sabuk', 60);
            $table->unsignedTinyInteger('urutan')->unique();
            $table->unsignedInteger('biaya_ukt')->default(0);
            $table->timestamps();
        });

        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dojo_id')->constrained('dojos')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('belt_id')->constrained('belts')->cascadeOnUpdate()->restrictOnDelete();
            $table->string('nia', 50)->nullable()->unique();
            $table->string('nama_lengkap', 120);
            $table->string('tempat_lahir', 80)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });

        Schema::create('ukt_periods', function (Blueprint $table) {
            $table->id();
            $table->string('nama_periode', 120);
            $table->date('tanggal_ujian');
            $table->string('lokasi_ujian', 150);
            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });

        Schema::create('ukt_invoices', function (Blueprint $table) {
            $table->id();
            $table->string('no_invoice', 60)->unique();
            $table->foreignId('ukt_period_id')->constrained('ukt_periods')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('dojo_id')->constrained('dojos')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
            $table->unsignedInteger('total_peserta')->default(0);
            $table->unsignedBigInteger('total_tagihan')->default(0);
            $table->enum('status', ['unpaid', 'pending', 'paid'])->default('unpaid');
            $table->string('bukti_bayar')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();

            $table->unique(['ukt_period_id', 'dojo_id']);
        });

        Schema::create('ukt_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ukt_period_id')->constrained('ukt_periods')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('ukt_invoice_id')->nullable()->constrained('ukt_invoices')->nullOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('belt_awal_id')->constrained('belts')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('belt_target_id')->constrained('belts')->cascadeOnUpdate()->restrictOnDelete();
            $table->unsignedInteger('biaya')->default(0);
            $table->enum('status_lulus', ['proses', 'lulus', 'tidak_lulus'])->default('proses');
            $table->timestamps();

            $table->unique(['ukt_period_id', 'student_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ukt_registrations');
        Schema::dropIfExists('ukt_invoices');
        Schema::dropIfExists('ukt_periods');
        Schema::dropIfExists('students');
        Schema::dropIfExists('belts');
        Schema::dropIfExists('dojos');
    }
};