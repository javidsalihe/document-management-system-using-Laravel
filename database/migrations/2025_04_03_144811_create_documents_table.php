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
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('document_name')->nullable();
            $table->text('document_purpose');
            $table->string('document_date')->nullable();
            $table->string('document_file');
            $table->string('document_folder_id')->nullable();
            $table->string('document_file_path');
            $table->integer('document_priority_id');
            $table->integer('document_type_id')->nullable();
            $table->integer('document_status_id');
            $table->integer('document_sender_id');
            $table->integer('document_recipient_id');
            $table->integer('document_saver_id');
            $table->timestamps();

            /*professional work
            $table->foreignId('document_type_id')->nullable()->constrained('document_types')->nullOnDelete();
            $table->foreignId('document_status_id')->constrained('document_statuses')->cascadeOnDelete();
            $table->foreignId('document_sender_id')->constrained('document_senders')->cascadeOnDelete();
            $table->foreignId('document_recipient_id')->constrained('document_recipients')->cascadeOnDelete();
            $table->foreignId('document_saver_id')->nullable()->constrained('users')->nullOnDelete();
            */
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
