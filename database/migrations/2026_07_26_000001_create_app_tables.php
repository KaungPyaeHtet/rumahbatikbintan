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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('price');
            $table->string('category')->default('Batik Tulis');
            $table->string('rating')->default('5.0');
            $table->string('image_url');
            $table->string('status')->default('Tersedia');
            $table->timestamps();
        });

        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('date')->nullable();
            $table->string('year')->default('2024');
            $table->string('month')->default('MAY');
            $table->string('day')->default('01');
            $table->string('location')->default('Desa Wisata Ekang Anculai');
            $table->text('desc')->nullable();
            $table->string('image_url');
            $table->timestamps();
        });

        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->text('question');
            $table->text('answer');
            $table->timestamps();
        });

        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->string('code')->nullable();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone');
            $table->string('package');
            $table->string('date');
            $table->string('participants');
            $table->string('status')->default('Menunggu');
            $table->timestamps();
        });

        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->string('sender_name');
            $table->string('email');
            $table->string('subject')->nullable();
            $table->text('message');
            $table->timestamps();
        });

        Schema::create('site_contents', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_contents');
        Schema::dropIfExists('messages');
        Schema::dropIfExists('reservations');
        Schema::dropIfExists('faqs');
        Schema::dropIfExists('events');
        Schema::dropIfExists('products');
    }
};
