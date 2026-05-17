<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('name')->change();
            $table->enum('role', ['client', 'worker', 'admin'])->default('client')->after('email');
            $table->enum('status', ['active', 'pending', 'suspended'])->default('active')->after('role');
            $table->unsignedTinyInteger('warning_count')->default(0)->after('status');
            $table->string('profile_photo')->nullable()->after('warning_count');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'status', 'warning_count', 'profile_photo']);
        });
    }
};
