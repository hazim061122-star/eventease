<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->enum('payment_type', ['Deposit', 'LO', 'LOU', 'Partial', 'Full']);
            $table->decimal('amount', 10, 2);
            $table->enum('status', ['Pending', 'Received', 'Verified'])->default('Pending');
            $table->string('reference_number', 50)->nullable();
            $table->date('received_date')->nullable();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('notes', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
