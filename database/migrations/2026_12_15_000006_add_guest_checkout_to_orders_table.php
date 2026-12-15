<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->change();
            $table->string('buyer_name', 120)->nullable()->after('user_id');
            $table->string('buyer_whatsapp', 30)->nullable()->after('buyer_name');
            $table->string('guest_token', 64)->nullable()->unique()->after('buyer_whatsapp');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropUnique(['guest_token']);
            $table->dropColumn(['buyer_name', 'buyer_whatsapp', 'guest_token']);
        });
    }
};
