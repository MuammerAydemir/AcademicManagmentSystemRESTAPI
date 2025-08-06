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
        Schema::create('exam_results', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->ulid('exam_id');
            $table->ulid('student_id');
            $table->unsignedTinyInteger('grade');
            $table->timestamps();

            $table->foreign('exam_id')->references('id')->on('exams')->onDelete('restrict');
            $table->foreign('student_id')->references('id')->on('students')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exam__results');
    }
};
