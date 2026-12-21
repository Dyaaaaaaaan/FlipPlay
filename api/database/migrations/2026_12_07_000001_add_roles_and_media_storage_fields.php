<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['user', 'creator'])->default('user')->after('password');
        });

        Schema::table('media', function (Blueprint $table) {
            $table->foreignId('created_by')->nullable()->after('units')->constrained('users')->nullOnDelete();
            $table->string('file_path')->nullable()->after('created_by');
        });
    }

    public function down(): void
    {
        Schema::table('media', function (Blueprint $table) {
            $table->dropConstrainedForeignId('created_by');
            $table->dropColumn('file_path');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
