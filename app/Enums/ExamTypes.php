<?php

namespace App\Enums;

enum ExamTypes:string
{
    case MULTIPLE_CH_EX='multiple_choice_exam';
    case ESSAY_EX='essay_exam';
    case ONLİNE_EX='online_exam';
    case SKILLS_EX='skills_exam';
}
