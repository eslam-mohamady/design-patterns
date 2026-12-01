<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->foreignId('event_id')->constrained()->cascadeOnDelete();
            $t->string('customer_email');
            $t->unsignedInteger('quantity');
            $t->unsignedInteger('subtotal_cents');
            $t->unsignedInteger('discount_cents')->default(0);
            $t->unsignedInteger('total_cents');
            $t->string('payment_method');
            $t->string('coupon')->nullable();
            $t->string('status')->default('pending');
            $t->string('payment_reference')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('orders'); }
};
