<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Local copy of the IMAP mailbox shown in the admin Inbox (synced by inbox:sync). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inbox_folders', function (Blueprint $table) {
            $table->id();
            $table->string('key', 20)->unique();      // inbox | sent | junk | trash
            $table->string('path');                   // IMAP path, e.g. INBOX.Sent
            $table->string('name');
            $table->unsignedBigInteger('uidvalidity')->nullable();
            $table->unsignedBigInteger('last_uid')->default(0);
            $table->unsignedInteger('total')->default(0);
            $table->unsignedInteger('unread')->default(0);
            $table->timestamp('synced_at')->nullable();
            $table->timestamps();
        });

        Schema::create('inbox_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inbox_folder_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('uid');
            $table->string('message_id')->nullable()->index();
            $table->string('in_reply_to')->nullable();
            $table->text('references')->nullable();
            $table->string('from_name')->nullable();
            $table->string('from_email')->nullable()->index();
            $table->json('to')->nullable();
            $table->json('cc')->nullable();
            $table->json('reply_to')->nullable();
            $table->string('subject')->nullable();
            $table->string('snippet', 300)->nullable();
            $table->longText('html')->nullable();
            $table->longText('text')->nullable();
            $table->json('attachments')->nullable();
            $table->boolean('seen')->default(false);
            $table->boolean('flagged')->default(false);
            $table->boolean('answered')->default(false);
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();

            $table->unique(['inbox_folder_id', 'uid']);
            $table->index(['inbox_folder_id', 'sent_at']);
            $table->index(['inbox_folder_id', 'seen']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inbox_messages');
        Schema::dropIfExists('inbox_folders');
    }
};
