<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('waf_logs', function (Blueprint $table) {
            $table->id();
            $table->string('ip_address', 45)->nullable();
            $table->string('method', 10)->nullable();
            $table->text('full_url')->nullable();
            $table->text('uri')->nullable();
            $table->text('query_string')->nullable();
            $table->text('user_agent')->nullable();
            $table->string('attack_type', 50)->nullable();
            $table->text('attack_pattern')->nullable();
            $table->text('payload')->nullable();
            $table->string('location', 20)->nullable()->comment('REQUEST_URI, QUERY_STRING, REQUEST_BODY, HEADER');
            $table->string('severity', 10)->nullable()->comment('LOW, MEDIUM, HIGH, CRITICAL');
            $table->string('action_taken', 20)->nullable()->comment('BLOCKED, LOGGED_ONLY');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('waf_logs');
    }
};
