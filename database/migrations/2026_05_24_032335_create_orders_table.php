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

            $table->string('tracking_code')->unique();

            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade');

            $table->string('customer_name');
            $table->string('customer_phone');
            $table->text('customer_address');
            $table->string('clothing_image')->nullable();
            $table->decimal('weight', 5, 2);
            $table->decimal('total_price', 10, 2);
            $table->enum('status', [
                'pending',
                'washing',
                'ironing',
                'completed',
                'taken',
            ])->default('pending');
            $table->date('order_date');
            $table->date('finish_date');
            $table->text('notes')->nullable();
            $table->softDeletes();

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
