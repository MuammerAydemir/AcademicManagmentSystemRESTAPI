<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Enums\AcademicTitles;
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
       Schema::table('professors', function (Blueprint $table){
        $table->enum('title',
        [AcademicTitles::RES_ASS->value,
        AcademicTitles::CLI_PROF->value,
        AcademicTitles::LEC->value,
        AcademicTitles::ASSI_PROF->value,
        AcademicTitles::ASSO_PROF->value,
        AcademicTitles::PROF->value]
    )->change();
       }); 
            
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('professors', function (Blueprint $table) {
            $table->string('title')->change();
        });
    }
};
