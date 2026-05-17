<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('worker_profiles', function (Blueprint $table) {
            $table->string('full_name')->nullable()->after('user_id');
            $table->string('barangay')->nullable()->after('address');
            $table->unsignedTinyInteger('years_of_experience')->default(0)->after('city');
            $table->string('gov_id_type')->nullable()->after('years_of_experience');
            $table->string('gov_id_number')->nullable()->after('gov_id_type');
            $table->string('gov_id_upload')->nullable()->after('gov_id_number');
            $table->string('credential_upload')->nullable()->after('gov_id_upload');
            $table->json('portfolio_images')->nullable()->after('credential_upload');
        });
    }

    public function down(): void
    {
        Schema::table('worker_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'full_name', 'barangay', 'years_of_experience',
                'gov_id_type', 'gov_id_number', 'gov_id_upload',
                'credential_upload', 'portfolio_images',
            ]);
        });
    }
};
