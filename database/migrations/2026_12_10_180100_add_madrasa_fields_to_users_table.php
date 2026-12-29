<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->foreignId('branch_id')
                ->nullable()
                ->after('id')
                ->constrained('branches')
                ->nullOnDelete();
            $table->string('phone', 32)->nullable()->after('email')->index();
            $table->string('locale', 8)->default('bn')->after('phone');
            $table->boolean('is_active')->default(true)->after('locale')->index();
            $table->boolean('can_view_all_branches')->default(false)->after('is_active');
            $table->text('app_authentication_secret')->nullable()->after('remember_token');
            $table->text('app_authentication_recovery_codes')->nullable()->after('app_authentication_secret');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('branch_id');
            $table->dropColumn([
                'phone',
                'locale',
                'is_active',
                'can_view_all_branches',
                'app_authentication_secret',
                'app_authentication_recovery_codes',
            ]);
        });
    }
};
