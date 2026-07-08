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
            $table->string('id')->primary();
            $table->string('name');
            $table->string('game_name');
            $table->string('slug')->unique();
            $table->bigInteger('price');
            $table->string('thumbnail')->nullable();
            $table->json('gallery')->nullable();
            $table->text('description')->nullable();
            $table->string('rank')->nullable();
            $table->string('skin')->nullable();
            $table->string('hero')->nullable();
            $table->string('status')->default('ready');
            $table->integer('views')->default(0);
            $table->integer('whatsapp_clicks')->default(0);
            $table->string('category_id')->nullable();
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
