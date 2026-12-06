<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Indexes for the admin dashboard counts and the date-ordered admin lists. */
return new class extends Migration
{
    private array $indexes = [
        'visitors' => [['created_at']],
        'portfolios' => [['created_at']],
        'contacts' => [['status'], ['created_at']],
        'responses' => [['created_at'], ['contact_id']],
        'news_letters' => [['created_at']],
    ];

    public function up(): void
    {
        foreach ($this->indexes as $table => $sets) {
            foreach ($sets as $columns) {
                $name = $table . '_' . implode('_', $columns) . '_index';
                if (Schema::hasTable($table) && ! Schema::hasIndex($table, $name)) {
                    Schema::table($table, fn (Blueprint $t) => $t->index($columns, $name));
                }
            }
        }
    }

    public function down(): void
    {
        foreach ($this->indexes as $table => $sets) {
            foreach ($sets as $columns) {
                $name = $table . '_' . implode('_', $columns) . '_index';
                if (Schema::hasTable($table) && Schema::hasIndex($table, $name)) {
                    Schema::table($table, fn (Blueprint $t) => $t->dropIndex($name));
                }
            }
        }
    }
};
