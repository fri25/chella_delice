<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->string('customer_name');
            $table->unsignedTinyInteger('rating');         // 1–5
            $table->text('comment')->nullable();
            $table->string('status', 20)->default('pending'); // ReviewStatus
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->index('status');
        });

        Schema::create('quote_requests', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('organization')->nullable();    // entreprise, église, association
            $table->string('phone', 30);
            $table->string('email')->nullable();
            $table->string('event_type')->nullable();
            $table->date('event_date')->nullable();
            $table->unsignedInteger('guests')->nullable();
            $table->unsignedInteger('budget')->nullable(); // FCFA
            $table->text('message');
            $table->string('status', 20)->default('new');  // QuoteStatus
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quote_requests');
        Schema::dropIfExists('reviews');
    }
};
