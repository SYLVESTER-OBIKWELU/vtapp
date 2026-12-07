<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Mailboxes from any provider, not only Hostinger: the encryption per server,
 * an optional login name (when it is not the email address) and the preset used.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mailboxes', function (Blueprint $table) {
            $table->string('provider', 40)->default('hostinger')->after('name');
            $table->string('username')->nullable()->after('provider'); // null = sign in with the email address
            $table->string('imap_encryption', 10)->default('ssl')->after('imap_port'); // ssl | starttls | none
            $table->string('smtp_encryption', 10)->default('ssl')->after('smtp_port');
        });
    }

    public function down(): void
    {
        Schema::table('mailboxes', function (Blueprint $table) {
            $table->dropColumn(['provider', 'username', 'imap_encryption', 'smtp_encryption']);
        });
    }
};
