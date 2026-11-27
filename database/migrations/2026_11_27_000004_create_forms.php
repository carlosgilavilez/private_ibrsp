<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('community_forms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->string('title', 200);
            $table->text('description')->nullable();
            $table->string('category', 30)->default('participacao');
            $table->string('status', 20)->default('rascunho')->index();
            $table->json('fields');
            $table->dateTime('closes_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('form_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('community_form_id')->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->json('answers');
            $table->timestamps();
            $table->unique(['community_form_id', 'user_id']);
        });
        Schema::create('form_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('community_form_id')->constrained()->restrictOnDelete();
            $table->foreignId('form_response_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->string('field_key', 60)->nullable();
            $table->string('original_name');
            $table->string('path');
            $table->string('mime_type', 150);
            $table->unsignedBigInteger('size');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('form_attachments');
        Schema::dropIfExists('form_responses');
        Schema::dropIfExists('community_forms');
    }
};
