<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedInteger('session_token_version')->default(1)->after('two_factor_confirmed_at');
        });

        Schema::create('security_events', function (Blueprint $table) {
            $table->id();
            $table->string('type', 80)->index();
            $table->string('severity', 20)->default('warning')->index(); // info, warning, high, critical
            $table->string('ip', 64)->nullable()->index();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('path', 255)->nullable();
            $table->text('details')->nullable();
            $table->timestamp('created_at')->useCurrent()->index();
        });

        Schema::create('blocked_ips', function (Blueprint $table) {
            $table->string('ip', 64)->primary();
            $table->string('reason', 255);
            $table->unsignedInteger('strike_count')->default(1);
            $table->timestamp('blocked_until')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blocked_ips');
        Schema::dropIfExists('security_events');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('session_token_version');
        });
    }
};
