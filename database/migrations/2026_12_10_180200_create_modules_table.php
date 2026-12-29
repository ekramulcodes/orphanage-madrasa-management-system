<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('modules', function (Blueprint $table): void {
            $table->id();
            $table->string('key', 64)->unique();
            $table->string('code', 16)->unique();
            $table->string('name_bn');
            $table->string('name_en');
            $table->text('description_bn')->nullable();
            $table->text('description_en')->nullable();
            $table->boolean('is_enabled')->default(true)->index();
            $table->boolean('is_core')->default(false);
            $table->json('depends_on')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('modules');
    }
};
