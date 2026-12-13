<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
  {
    if (Schema::hasColumn('ai_assistant_sessions', 'context_id')) {
      Schema::table('ai_assistant_sessions', function (Blueprint $table) {
        $table->dropForeign(['context_id']);
        $table->dropColumn('context_id');
      });
    }

    Schema::dropIfExists('ai_assistant_contexts');
  }

  public function down(): void
  {
    Schema::create('ai_assistant_contexts', function (Blueprint $table) {
      $table->id();
      $table->uuid('uuid')->unique();
      $table->string('name');
      $table->text('description')->nullable();
      $table->text('system_prompt');
      $table->string('default_model')->nullable();
      $table->float('temperature')->default(0.3);
      $table->integer('max_tokens')->default(3072);
      $table->boolean('is_active')->default(true);
      $table->json('allowed_tools')->nullable();
      $table->json('starter_prompts')->nullable();
      $table->integer('sort_order')->default(0);
      $table->timestamps();
      $table->softDeletes();
    });

    Schema::table('ai_assistant_sessions', function (Blueprint $table) {
      $table->foreignId('context_id')->nullable()->after('user_id')->constrained('ai_assistant_contexts')->noActionOnDelete();
    });
  }
};
