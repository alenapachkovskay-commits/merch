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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('delivery_method_id')->constrained()->restrictOnDelete();
            $table->foreignId('payment_method_id')->constrained()->restrictOnDelete();
            $table->foreignId('promocode_id')->nullable()->constrained()->nullOnDelete();

            $table->string('recipient_name');
            $table->string('recipient_email');
            $table->string('recipient_phone')->nullable();
            $table->text('delivery_address')->nullable();
            $table->text('comment')->nullable();
            $table->string('cdek_tracking_number')->nullable();

            $table->decimal('subtotal', 10, 2);
            $table->decimal('discount_amount', 10, 2)->default(0);
            $table->decimal('delivery_cost', 10, 2);
            $table->decimal('total', 10, 2);

            $table->enum('shipping_status', ['new', 'processing', 'shipped', 'delivered'])->default('new');
            $table->enum('payment_status', ['unpaid', 'paid', 'refunded'])->default('unpaid');
            $table->boolean('consent_given')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
