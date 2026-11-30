<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('editor')->after('password');
            $table->boolean('is_active')->default(true)->after('role');
            $table->timestamp('last_login_at')->nullable()->after('is_active');
        });

        // A page on the site. System pages are bound to fixed routes; custom pages live at /{slug}.
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();             // home, about, residence … or custom slug
            $table->string('title');
            $table->string('slug')->unique();            // URL path without leading slash ('' for home)
            $table->string('template', 30)->default('page'); // home | page | residence
            $table->boolean('is_system')->default(false);
            $table->boolean('is_published')->default(true);
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('og_image')->nullable();
            $table->string('enquire_href')->nullable();
            $table->unsignedInteger('sort')->default(0);
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // A widget on a page, rendered in order.
        Schema::create('sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('page_id')->constrained()->cascadeOnDelete();
            $table->string('type', 60);
            $table->string('label')->nullable();
            $table->json('data')->nullable();
            $table->boolean('is_visible')->default(true);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
            $table->index(['page_id', 'sort']);
        });

        // Residences (projects).
        Schema::create('residences', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('area')->nullable();
            $table->string('location')->nullable();
            $table->string('status', 20)->default('Upcoming'); // Upcoming | Ongoing | Completed
            $table->string('order', 20)->default('corinthian'); // doric | ionic | corinthian
            $table->string('image')->nullable();
            $table->string('tagline')->nullable();
            $table->text('summary')->nullable();
            $table->json('facts')->nullable();
            $table->json('units')->nullable();
            $table->json('features')->nullable();
            $table->json('gallery')->nullable();
            $table->json('nearby')->nullable();
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        // Neighbourhoods we build in.
        Schema::create('neighbourhoods', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('info')->nullable();
            $table->string('image')->nullable();
            $table->foreignId('residence_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        // Enquiries from every site form.
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('type', 20)->default('buyer'); // buyer | landowner | general
            $table->string('name');
            $table->string('cc', 8)->nullable();
            $table->string('phone', 40)->nullable();
            $table->string('email')->nullable();
            $table->string('residence')->nullable();
            $table->string('land_location')->nullable();
            $table->string('land_size', 60)->nullable();
            $table->string('road_width', 60)->nullable();
            $table->string('pref', 20)->nullable();
            $table->text('message')->nullable();
            $table->string('source')->nullable();
            $table->string('status', 20)->default('new'); // new | in_progress | replied | archived
            $table->text('notes')->nullable();
            $table->json('replies')->nullable();
            $table->string('ip', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamps();
            $table->index(['status', 'created_at']);
        });

        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('path')->unique();     // relative to public/, e.g. assets/img/x.jpg or uploads/2026/11/x.jpg
            $table->string('name');
            $table->string('mime', 120)->nullable();
            $table->unsignedBigInteger('size')->default(0);
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            $table->string('alt')->nullable();
            $table->string('category', 40)->default('other');
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->json('value')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
        Schema::dropIfExists('media');
        Schema::dropIfExists('leads');
        Schema::dropIfExists('neighbourhoods');
        Schema::dropIfExists('residences');
        Schema::dropIfExists('sections');
        Schema::dropIfExists('pages');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'is_active', 'last_login_at']);
        });
    }
};
