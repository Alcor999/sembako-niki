<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->foreignId('supplier_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('purchase_id')->nullable()->constrained('purchases')->nullOnDelete();
            $table->foreignId('purchase_item_id')->nullable()->constrained('purchase_items')->nullOnDelete();
            $table->string('batch_code', 100);
            $table->date('expired_at')->nullable();
            $table->dateTime('received_at')->nullable();
            $table->unsignedInteger('qty_received')->default(0);
            $table->unsignedInteger('qty_remaining')->default(0);
            $table->timestamps();

            $table->index(['product_id', 'expired_at']);
            $table->index(['product_id', 'qty_remaining']);
            $table->unique(['purchase_item_id', 'batch_code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_batches');
    }
};
