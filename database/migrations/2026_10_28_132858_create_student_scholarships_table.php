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
        Schema::create('student_scholarships', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('scholarship_id');
            $table->uuid('student_id');
            $table->uuid('academic_year_id');
            $table->string('assistance_type', 50)->default('tunai');
            $table->decimal('amount', 12, 2)->default(0);
            $table->date('received_date');
            $table->string('reference_number', 100)->nullable();
            $table->text('notes')->nullable();
            $table->string('proof_file_path')->nullable();
            $table->uuid('recorded_by')->nullable();
            $table->timestamps();

            $table->index('scholarship_id');
            $table->index('student_id');
            $table->index('academic_year_id');
            $table->index(['student_id', 'academic_year_id']);
            $table->index('received_date');
        });

        // Add foreign key constraints gracefully if supported by database collation/engine
        foreach ([
            fn () => Schema::table('student_scholarships', fn (Blueprint $t) => $t->foreign('scholarship_id')->references('id')->on('scholarships')->cascadeOnDelete()),
            fn () => Schema::table('student_scholarships', fn (Blueprint $t) => $t->foreign('student_id')->references('id')->on('students')->cascadeOnDelete()),
            fn () => Schema::table('student_scholarships', fn (Blueprint $t) => $t->foreign('academic_year_id')->references('id')->on('academic_years')->cascadeOnDelete()),
            fn () => Schema::table('student_scholarships', fn (Blueprint $t) => $t->foreign('recorded_by')->references('id')->on('users')->nullOnDelete()),
        ] as $constraint) {
            try {
                $constraint();
            } catch (Throwable) {
                // Ignore constraint failure if server has collation/engine differences
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_scholarships');
    }
};
