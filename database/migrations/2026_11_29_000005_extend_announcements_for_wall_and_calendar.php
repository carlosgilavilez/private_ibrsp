<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('announcements', function (Blueprint $table) {
            $table->string('kind', 24)->default('comunicado')->index();
            $table->text('external_url')->nullable();
            $table->string('cover_image_path')->nullable();
            $table->dateTime('starts_at')->nullable()->index();
            $table->dateTime('ends_at')->nullable();
            $table->string('location', 240)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('announcements', fn (Blueprint $table) => $table->dropColumn(['kind', 'external_url', 'cover_image_path', 'starts_at', 'ends_at', 'location']));
    }
};
