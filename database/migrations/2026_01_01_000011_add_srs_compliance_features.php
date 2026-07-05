<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event_change_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->foreignId('requested_by')->constrained('users')->cascadeOnDelete();
            $table->string('subject', 100);
            $table->text('details');
            $table->enum('status', ['Pending', 'Approved', 'Rejected', 'Completed'])->default('Pending');
            $table->text('staff_response')->nullable();
            $table->foreignId('resolved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->date('due_date')->nullable()->after('received_date');
            $table->timestamp('reminder_sent_at')->nullable()->after('due_date');
        });

        Schema::create('kpi_targets', function (Blueprint $table) {
            $table->id();
            $table->string('month', 7)->unique();
            $table->decimal('revenue_target', 12, 2)->default(50000);
            $table->unsignedInteger('event_target')->default(10);
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kpi_targets');
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['due_date', 'reminder_sent_at']);
        });
        Schema::dropIfExists('event_change_requests');
    }
};
