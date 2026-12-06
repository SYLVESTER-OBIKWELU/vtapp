<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * - contacts.email was unique, so a second enquiry from the same person failed to save.
 * - responses.body was VARCHAR(255), too short for replies (and rich-text HTML).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasIndex('contacts', 'contacts_email_unique')) {
            Schema::table('contacts', function (Blueprint $table) {
                $table->dropUnique('contacts_email_unique');
            });
        }

        Schema::table('responses', function (Blueprint $table) {
            $table->longText('body')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('responses', function (Blueprint $table) {
            $table->string('body')->nullable()->change();
        });
    }
};
