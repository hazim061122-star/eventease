<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('department_readiness', function (Blueprint $table) {
            $table->id();
            $table->foreignId('beo_id')->constrained('beos')->cascadeOnDelete();
            $table->string('department', 50); // Housekeeping, F&B, Banquet, Engineering, Security, IT, Front Office
            $table->enum('status', ['Pending', 'Confirmed', 'Need Changes', 'Ready'])->default('Pending');
            $table->timestamp('acknowledged_date')->nullable();
            $table->foreignId('acknowledged_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('notes', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('department_readiness');
    }
};
