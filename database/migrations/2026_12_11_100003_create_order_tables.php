<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('number', 20)->unique();        // CHD-2026-00042
            $table->string('tracking_token', 64)->unique();

            // Client (pas de compte)
            $table->string('customer_name');
            $table->string('customer_phone', 30);          // WhatsApp
            $table->string('customer_email')->nullable();
            $table->string('customer_area')->nullable();   // quartier
            $table->text('notes')->nullable();

            // Récupération
            $table->string('fulfillment', 20);             // FulfillmentType
            $table->foreignId('delivery_zone_id')->nullable()->constrained()->nullOnDelete();
            $table->string('delivery_address')->nullable();
            $table->dateTime('scheduled_at');              // date/heure de retrait ou livraison

            // Montants (FCFA)
            $table->unsignedInteger('subtotal');
            $table->unsignedInteger('delivery_fee')->default(0);
            $table->unsignedInteger('discount')->default(0);
            $table->unsignedInteger('total');
            $table->unsignedTinyInteger('deposit_rate')->default(0);
            $table->unsignedInteger('deposit_amount')->default(0);
            $table->unsignedInteger('amount_paid')->default(0);
            $table->foreignId('promo_code_id')->nullable()->constrained()->nullOnDelete();

            $table->string('payment_mode', 20);            // PaymentMode
            $table->string('status', 20);                  // OrderStatus
            $table->string('payment_status', 20)->default('unpaid'); // PaymentStatus
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->string('source', 50)->nullable();      // utm_source : facebook, tiktok, whatsapp…
            $table->timestamps();

            $table->index(['status', 'scheduled_at']);
            $table->index('scheduled_at');
            $table->index('customer_phone');
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('product_variant_id')->nullable()->constrained()->nullOnDelete();
            // Instantanés : la commande reste juste même si le catalogue change
            $table->string('product_name');
            $table->string('variant_label')->nullable();
            $table->unsignedInteger('unit_price');
            $table->unsignedSmallInteger('quantity');
            $table->unsignedInteger('line_total');
            // { options: [{group, label, price_delta}], message, theme, colors }
            $table->json('customization')->nullable();
            $table->string('inspiration_photo')->nullable();
            $table->timestamps();
        });

        Schema::create('order_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('from', 20)->nullable();
            $table->string('to', 20);
            $table->string('note')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('provider', 20);                // PaymentProvider
            $table->string('provider_reference')->nullable();
            $table->string('kind', 20);                    // PaymentKind
            $table->unsignedInteger('amount');
            $table->string('status', 20)->default('pending'); // TransactionStatus
            $table->string('payment_method')->nullable();  // mtn, moov…
            $table->json('payload')->nullable();           // dernière réponse brute de l'agrégateur
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->unique(['provider', 'provider_reference']);
        });
    }

    public function down(): void
    {
        foreach (['payments', 'order_status_histories', 'order_items', 'orders'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
