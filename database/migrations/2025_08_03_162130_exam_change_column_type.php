<?php

use App\Enums\ExamTypes;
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
        Schema::table('exams',function (Blueprint $table){
              $table->enum('type',[
                ExamTypes::MULTIPLE_CH_EX->value,
                ExamTypes::ESSAY_EX->value,
                ExamTypes::ONLİNE_EX->value,
                ExamTypes::SKILLS_EX->value,
            ])->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
       Schema::table('exams',function (Blueprint $table){
              $table->string('type')->change();
        });
    }
};
