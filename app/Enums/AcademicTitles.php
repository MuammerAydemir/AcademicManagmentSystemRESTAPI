<?php

namespace App\Enums;

enum AcademicTitles:string
{
    case RES_ASS = 'research_assistant';
    case CLI_PROF = 'clinical_professor';
    case LEC = 'lecturer';
    case ASSI_PROF = 'assistant_professor';
    case ASSO_PROF = 'associate_professor';
    case PROF = 'professor';
}
