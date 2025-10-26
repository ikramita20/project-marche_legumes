<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('orders', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->decimal('subtotal', 10, 2);
    $table->decimal('delivery_fee', 10, 2);
    $table->decimal('total', 10, 2);
    $table->string('status')->default('en attente');
    $table->string('shipping_address');
    $table->string('shipping_city');
    $table->string('shipping_postal_code', 20);
    $table->json('customer_info');
    $table->text('notes')->nullable();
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
