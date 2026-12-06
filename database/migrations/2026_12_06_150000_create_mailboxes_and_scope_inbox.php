<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Extra Hostinger mailboxes for the admin Inbox and Compose. The mailbox in .env
 * (IMAP_USERNAME / MAIL_*) stays the default and is represented by mailbox_id = NULL.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mailboxes', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->string('name')->nullable();     // display / "from" name
            $table->text('password');               // encrypted (APP_KEY)
            $table->string('imap_host')->default('imap.hostinger.com');
            $table->unsignedSmallInteger('imap_port')->default(993);
            $table->string('smtp_host')->default('smtp.hostinger.com');
            $table->unsignedSmallInteger('smtp_port')->default(465);
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });

        Schema::table('inbox_folders', function (Blueprint $table) {
            $table->foreignId('mailbox_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
            $table->dropUnique(['key']);
            $table->unique(['mailbox_id', 'key']);
        });

        Schema::table('sent_emails', function (Blueprint $table) {
            $table->foreignId('mailbox_id')->nullable()->after('user_id')->constrained()->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('sent_emails', function (Blueprint $table) {
            $table->dropConstrainedForeignId('mailbox_id');
        });
        Schema::table('inbox_folders', function (Blueprint $table) {
            $table->dropUnique(['mailbox_id', 'key']);
            $table->dropConstrainedForeignId('mailbox_id');
            $table->unique('key');
        });
        Schema::dropIfExists('mailboxes');
    }
};
