<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('module_secrets', function (Blueprint $table) {
            $table->foreignUuid('module_id')
                ->primary()
                ->constrained('modules')
                ->cascadeOnDelete();
            $table->text('full_link_url')->nullable();
            $table->text('full_storage_path')->nullable();
            $table->string('full_original_extension', 20)->nullable();
            $table->text('delivery_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('module_secrets');
    }
};
