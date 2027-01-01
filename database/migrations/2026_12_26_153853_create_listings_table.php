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
        Schema::create('listings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('slug')->unique();
            $table->string('title', 180);
            $table->text('description');
            $table->string('type', 20)->default('sale');
            $table->text('swap_wanted')->nullable();
            $table->string('category', 80);
            $table->string('condition', 40);
            $table->text('condition_detail')->nullable();
            $table->unsignedBigInteger('price_minor')->nullable();
            $table->char('currency', 3)->default('USD');
            $table->string('retail_note')->nullable();
            $table->string('campus', 150);
            $table->string('campus_code', 40);
            $table->string('pickup_campus', 150)->nullable();
            $table->string('pickup_spot', 180)->nullable();
            $table->text('pickup_tip')->nullable();
            $table->string('status', 20)->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'published_at']);
            $table->index(['campus_code', 'category', 'type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('listings');
    }
};
