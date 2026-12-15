<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('modules', function (Blueprint $table) {
            $table->string('preview_path_2')->nullable()->after('preview_mime');
            $table->string('preview_mime_2', 100)->nullable()->after('preview_path_2');
        });

        Schema::create('stored_files', function (Blueprint $table) {
            $table->string('path')->primary();
            $table->string('mime', 100)->nullable();
            $table->unsignedInteger('size')->default(0);
            $table->longText('content_base64');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stored_files');

        Schema::table('modules', function (Blueprint $table) {
            $table->dropColumn(['preview_path_2', 'preview_mime_2']);
        });
    }
};
