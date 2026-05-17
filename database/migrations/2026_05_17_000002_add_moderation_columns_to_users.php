<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('suspended_until')->nullable()->after('warning_count');
            $table->string('ban_reason', 500)->nullable()->after('suspended_until');
            $table->string('moderation_note', 500)->nullable()->after('ban_reason');
            $table->boolean('messaging_muted')->default(false)->after('moderation_note');
            $table->boolean('booking_restricted')->default(false)->after('messaging_muted');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'suspended_until', 'ban_reason', 'moderation_note',
                'messaging_muted', 'booking_restricted',
            ]);
        });
    }
};
