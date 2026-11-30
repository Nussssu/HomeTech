<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Shown in the home page residences slider (all current residences stay featured).
        Schema::table('residences', function (Blueprint $table) {
            $table->boolean('is_featured')->default(true)->after('is_published');
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('user_name')->nullable();          // kept even if the user is deleted
            $table->string('action', 40);                      // created, updated, deleted, signed_in, sent …
            $table->string('module', 60);                      // Lead, Page, Section, User Account …
            $table->string('category', 20);                    // leads | mail | users | content | system
            $table->string('subject_type')->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->string('description');
            $table->json('details')->nullable();
            $table->string('ip', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->index(['category', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::table('residences', function (Blueprint $table) {
            $table->dropColumn('is_featured');
        });
    }
};
