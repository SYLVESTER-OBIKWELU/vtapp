<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Conversation grouping for the admin inbox (like Gmail threads). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inbox_messages', function (Blueprint $table) {
            $table->string('thread_id', 191)->nullable()->after('references')->index();
        });
    }

    public function down(): void
    {
        Schema::table('inbox_messages', function (Blueprint $table) {
            $table->dropIndex(['thread_id']);
            $table->dropColumn('thread_id');
        });
    }
};
