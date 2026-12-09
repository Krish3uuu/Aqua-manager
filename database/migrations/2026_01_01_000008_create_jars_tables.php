<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jar_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained();
            $table->string('movement_type', 30);
            $table->integer('quantity');
            $table->date('movement_date');
            $table->string('reference_type', 120)->nullable();
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['organization_id', 'customer_id'], 'jar_mov_cust_idx');
        });

        Schema::create('jar_deposits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->decimal('deposit_balance', 15, 2)->default(0);
            $table->timestamps();
            $table->unique(['organization_id', 'customer_id']);
        });

        Schema::create('jar_deposit_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jar_deposit_id')->constrained()->cascadeOnDelete();
            $table->string('transaction_type', 30);
            $table->decimal('amount', 15, 2);
            $table->date('transaction_date');
            $table->foreignId('payment_account_id')->nullable()->constrained()->nullOnDelete();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jar_deposit_transactions');
        Schema::dropIfExists('jar_deposits');
        Schema::dropIfExists('jar_movements');
    }
};
