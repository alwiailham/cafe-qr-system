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
            $table->string('order_code', 20)->unique();
            $table->foreignId('table_id')->constrained()->onDelete('restrict');
            $table->decimal('total_price', 12, 2);
            $table->enum('status', ['pending', 'unpaid', 'paid', 'completed', 'cancelled'])->default('pending');
            $table->enum('payment_method', ['cash', 'online'])->nullable();
            $table->boolean('is_printed')->default(false);
            $table->text('note')->nullable();
            $table->timestamp('ordered_at')->useCurrent();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();
            
            $table->index(['order_code', 'status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};