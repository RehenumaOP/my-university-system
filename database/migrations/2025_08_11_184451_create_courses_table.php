<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
// Removed unused DB facade
// use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('courses', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('department_id');
            $table->unsignedInteger('semester_id');
            
            // The unique constraint is enforced here. Length validation should be in the Form Request.
            $table->string('course_code')->unique();
            
            $table->string('course_name');
            // This column definition is perfect for the credit range.
            $table->decimal('credit', 3, 1); // e.g. 0.5 - 5.0
            $table->timestamps();

            $table->foreign('department_id')->references('id')->on('departments')->onDelete('cascade');
            $table->foreign('semester_id')->references('id')->on('semesters')->onDelete('restrict');
        });

        // The two problematic DB::statement lines that caused the 'syntax error' 
        // in SQLite have been removed. Use Form Requests for validation.
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::dropIfExists('courses');
    }
};
