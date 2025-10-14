<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void {

        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('barbershop_id')->constrained()->cascadeOnDelete();
            $table->foreignId('plan_id')->nullable()->constrained()->nullOnDelete();

            $table->string('gateway')->default('stripe')->index(); // Stripe, PayPal, etc.
            $table->string('gateway_subscription_id')->nullable()->index(); // Stripe subscription id
            $table->string('gateway_price_id')->nullable()->index(); // SKU or price id

            $table->integer('quantity')->nullable(); // seats/users
            $table->json('metadata')->nullable(); // extra data

            $table->timestamps();

            $table->unique(['barbershop_id','gateway_subscription_id'], 'subs_barbershop_gateway_unique');
        });

    }

    public function down(): void {
    Schema::dropIfExists('subscriptions');
    }
};
