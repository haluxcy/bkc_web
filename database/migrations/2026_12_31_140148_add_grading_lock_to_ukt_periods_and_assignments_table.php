<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('ukt_periods', function (Blueprint $table) {
            $table->timestamp('grading_closed_at')->nullable()->after('is_active');
            $table->foreignId('grading_closed_by')->nullable()->after('grading_closed_at')->constrained('users')->nullOnDelete();
        });

        Schema::table('ukt_examiner_assignments', function (Blueprint $table) {
            $table->timestamp('locked_at')->nullable()->after('excel_path');
            $table->foreignId('locked_by')->nullable()->after('locked_at')->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('ukt_examiner_assignments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('locked_by');
            $table->dropColumn('locked_at');
        });

        Schema::table('ukt_periods', function (Blueprint $table) {
            $table->dropConstrainedForeignId('grading_closed_by');
            $table->dropColumn('grading_closed_at');
        });
    }
};