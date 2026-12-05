<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mcp_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('tool', 100);
            $table->string('action', 20); // read | create | update | delete | sql
            $table->string('target')->nullable(); // model/table and record id
            $table->json('arguments')->nullable();
            $table->text('result')->nullable();
            $table->boolean('success')->default(true);
            $table->string('ip', 45)->nullable();
            $table->string('client')->nullable();
            $table->timestamps();

            $table->index(['tool', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mcp_audit_logs');
    }
};
