<?php

namespace App\Enums;

enum UserTypes:string
{
    case STUDENT = 'student';
    case PROFESSOR = 'professor';
    case ADMIN = 'admin';
}
