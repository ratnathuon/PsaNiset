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
            $table->string('listing_id')->unique();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('price');
            $table->unsignedInteger('price_numeric')->default(0);
            $table->string('retail_note')->nullable();
            $table->string('badge');
            $table->string('type')->index();
            $table->string('status')->default('active')->index();
            $table->string('campus');
            $table->string('campus_code')->index();
            $table->string('category')->index();
            $table->string('condition');
            $table->string('condition_detail')->nullable();
            $table->string('pickup_campus')->nullable();
            $table->string('pickup_spot')->nullable();
            $table->text('pickup_tip')->nullable();
            $table->string('payment_methods')->nullable();
            $table->text('description')->nullable();
            $table->string('image_path');
            $table->string('posted_label')->nullable();
            $table->json('seller_meta')->nullable();
            $table->timestamps();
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
