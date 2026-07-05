<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('beos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->string('beo_number', 20)->unique();
            $table->string('pdf_path', 255)->nullable();
            $table->json('attachments')->nullable(); // array of uploaded file paths
            $table->text('special_notes')->nullable(); // extra notes at BEO generation time
            $table->timestamp('generated_date')->nullable();
            $table->timestamp('distributed_date')->nullable();
            $table->foreignId('distributed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->json('distributed_departments')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('beos');
    }
};
