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
            $table->string('order_code')->unique();
            $table->foreignId('canteen_id')->constrained('canteens')->cascadeOnDelete();
            $table->string('student_name');
            $table->string('student_id_number')->nullable();
            $table->string('order_type'); // dine_in | take_away
            $table->string('pickup_time'); // contoh: "12:15"
            $table->string('payment_method'); // qris | e_wallet | cash_counter
            $table->decimal('total_price', 10, 2);
            $table->string('status')->default('Pending'); // Pending | Preparing | Ready
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('menu_id')->constrained('menus')->cascadeOnDelete();
            $table->string('menu_name');
            $table->decimal('unit_price', 10, 2);
            $table->integer('qty');
            $table->decimal('subtotal', 10, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};