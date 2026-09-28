<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['topup', 'transfer_in', 'transfer_out', 'payment']);
            $table->decimal('amount', 15, 2);
            $table->string('description')->nullable();
            $table->foreignId('target_user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('reference_number')->unique();
            $table->enum('status', ['success', 'failed', 'pending'])->default('success');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
