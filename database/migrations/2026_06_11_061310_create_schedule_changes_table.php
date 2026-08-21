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
        Schema::create('schedule_changes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('schedule_entry_id')->constrained('schedule_entries')->cascadeOnDelete();
            $table->foreignUuid('created_by')->constrained('users')->cascadeOnDelete();
            $table->foreignUuid('substitute_teacher_id')->nullable()->constrained('teachers')->nullOnDelete();
            $table->foreignUuid('new_room_id')->nullable()->constrained('rooms')->nullOnDelete();
            $table->foreignUuid('new_time_slot_id')->nullable()->constrained('time_slots')->nullOnDelete();
            $table->date('change_date')->index();
            $table->enum('change_type', ['substitution', 'cancellation', 'room_change', 'reschedule']);
            $table->text('reason')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedule_changes');
    }
};
