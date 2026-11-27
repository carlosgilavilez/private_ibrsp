<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->string('title');
            $table->text('body');
            $table->boolean('pinned')->default(false);
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('prayer_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->string('subject');
            $table->string('person');
            $table->json('categories');
            $table->text('body');
            $table->string('audience', 20)->default('lideranca')->index();
            $table->string('status', 20)->default('em_oracao')->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('prayer_supports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prayer_request_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['prayer_request_id', 'user_id']);
        });

        Schema::table('files', function (Blueprint $table) {
            $table->string('path')->nullable()->change();
            $table->string('mime_type')->nullable()->change();
            $table->unsignedBigInteger('size')->default(0)->change();
            $table->string('disk', 20)->default('local');
            $table->string('category', 30)->default('documentos')->index();
            $table->string('series')->nullable();
            $table->string('speaker')->nullable();
            $table->date('lesson_date')->nullable();
            $table->text('external_url')->nullable();
            $table->boolean('downloads_enabled')->default(true);
            $table->json('download_roles')->nullable();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('files', function (Blueprint $table) {
            $table->dropColumn(['disk', 'category', 'series', 'speaker', 'lesson_date', 'external_url', 'downloads_enabled', 'download_roles', 'deleted_at']);
        });
        Schema::dropIfExists('prayer_supports');
        Schema::dropIfExists('prayer_requests');
        Schema::dropIfExists('announcements');
    }
};
