<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ukt_examiner_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ukt_period_id')->constrained('ukt_periods')->cascadeOnDelete();
            $table->foreignId('belt_id')->constrained('belts')->cascadeOnDelete();
            $table->foreignId('examiner_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedTinyInteger('max_students')->default(15);
            $table->string('excel_path')->nullable();
            $table->timestamp('exported_at')->nullable();
            $table->timestamps();

            $table->unique(['ukt_period_id', 'belt_id', 'examiner_id'], 'ukt_assign_unique');
        });

        Schema::create('ukt_assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ukt_registration_id')->constrained('ukt_registrations')->cascadeOnDelete();
            $table->foreignId('ukt_examiner_assignment_id')->constrained('ukt_examiner_assignments')->cascadeOnDelete();
            $table->foreignId('examiner_id')->constrained('users')->cascadeOnDelete();
            $table->json('scores')->nullable();
            $table->enum('recommendation', ['pending', 'lulus', 'tidak_lulus'])->default('pending');
            $table->text('notes')->nullable();
            $table->timestamp('graded_at')->nullable();
            $table->timestamps();

            $table->unique('ukt_registration_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ukt_assessments');
        Schema::dropIfExists('ukt_examiner_assignments');
    }
};