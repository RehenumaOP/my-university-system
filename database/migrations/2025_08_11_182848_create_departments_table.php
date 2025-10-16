<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
// We remove the unused DB facade since the problematic line is gone.
// use Illuminate\Support\Facades\DB; 

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('departments', function (Blueprint $table) {
            $table->bigIncrements('id');
            // This defines the column as a string with a maximum length of 7 and enforces uniqueness.
            // Application-level validation is required to enforce the minimum length (2).
            $table->string('department_code', 7)->unique();
            $table->string('department_name');
            $table->timestamps();
        });

        // The problematic DB::statement was here. It has been removed 
        // because it is incompatible with SQLite and often unnecessary 
        // when using Eloquent/Laravel validation.
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::dropIfExists('departments');
    }
};
