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
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('employee')->after('password')->index();
            $table->foreignId('department_id')->nullable()->after('role')->constrained()->nullOnDelete();
            $table->string('job_title')->nullable()->after('department_id');
            $table->string('phone', 30)->nullable()->after('job_title');
            $table->string('profile_photo_path')->nullable()->after('phone');
            $table->date('date_joined')->nullable()->after('profile_photo_path');
            $table->boolean('is_active')->default(true)->after('date_joined');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('department_id');
            $table->dropColumn(['role', 'job_title', 'phone', 'profile_photo_path', 'date_joined', 'is_active']);
        });
    }
};
