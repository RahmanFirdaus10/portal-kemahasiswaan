<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_admin')->default(false);
        });

        Schema::create('clubs', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('category', 50);
            $table->text('description');
            $table->string('leader')->nullable();
            $table->string('contact')->nullable();
            $table->string('schedule')->nullable();
            $table->string('logo_url', 500)->nullable();
            $table->timestamps();
        });

        Schema::create('club_events', function (Blueprint $table) {
            $table->id();
            // Jika UKM dihapus, agendanya ikut terhapus
            $table->foreignId('club_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('location');
            $table->dateTime('starts_at');
            $table->dateTime('ends_at')->nullable();
            $table->timestamps();
        });

        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('type', 20); // berita | pengumuman
            $table->string('title');
            $table->text('body');
            $table->date('published_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
        Schema::dropIfExists('club_events');
        Schema::dropIfExists('clubs');
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('is_admin'));
    }
};
