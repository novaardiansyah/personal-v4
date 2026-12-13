<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
  {
    Schema::table('backup_storages', function (Blueprint $table) {
      $table->foreignId('type_id')->nullable()->after('provider_id')->constrained('backup_storage_types')->noActionOnDelete();
    });
  }

  public function down(): void
  {
    Schema::table('backup_storages', function (Blueprint $table) {
      $table->dropForeign(['type_id']);
      $table->dropColumn('type_id');
    });
  }
};
