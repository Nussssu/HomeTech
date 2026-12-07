<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Saved admin changes that Ctrl+Z (Undo) can take back. */
    public function up(): void
    {
        Schema::create('undo_steps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('batch', 40)->index();
            $table->string('model', 120);
            $table->string('model_key', 120);
            $table->string('action', 10); // created | updated | deleted
            $table->longText('before')->nullable();
            $table->string('label')->default('');
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('undo_steps');
    }
};
