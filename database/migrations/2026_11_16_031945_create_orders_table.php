<?php

use App\Enums\OrderStatus;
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
            $table->string('order_number')->unique();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->string('status')->default(OrderStatus::PendingPayment->value);
            $table->unsignedBigInteger('subtotal_amount');
            $table->unsignedBigInteger('shipping_cost');
            $table->unsignedBigInteger('total_amount');
            $table->foreignId('address_id')->nullable()->constrained()->nullOnDelete();

            // Snapshot alamat pengiriman pada saat order dibuat.
            $table->string('recipient_name');
            $table->string('phone');
            $table->string('province_name');
            $table->string('city_name');
            $table->string('subdistrict_name')->nullable();
            $table->string('postal_code');
            $table->text('address_line');

            $table->text('notes')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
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
