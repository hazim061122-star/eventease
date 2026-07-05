<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('clients')->cascadeOnDelete();
            $table->string('event_name', 100);
            $table->string('event_type', 50); // Wedding, Conference, Gala, Meeting
            $table->date('event_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('venue', 100); // room/ballroom
            $table->integer('pax_number');
            $table->string('setup_type', 50)->nullable(); // Theatre, Round, Classroom
            $table->text('special_requests')->nullable();
            $table->enum('status', ['Tentative', 'Confirmed', 'Completed', 'Cancelled'])->default('Tentative');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
