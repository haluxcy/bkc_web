<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'pelatih', 'bendahara', 'kestafel'])
                ->default('pelatih')
                ->after('password');
            $table->string('dan_level', 30)->nullable()->after('role');
            $table->string('no_hp', 25)->nullable()->after('dan_level');
            $table->boolean('is_active')->default(true)->after('no_hp');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'dan_level', 'no_hp', 'is_active']);
        });
    }
};