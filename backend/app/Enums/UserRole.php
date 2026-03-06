<?php

namespace App\Enums;

enum UserRole: string
{
    case ADMINISTRADOR = 'administrador';
    case SECRETARIA = 'secretaria';
    case PROFESSOR = 'professor';
    case TUTOR = 'tutor';
    case ALUNO = 'aluno';

    public function canManageCourses(): bool
    {
        return in_array($this, [self::ADMINISTRADOR, self::SECRETARIA, self::PROFESSOR], true);
    }

    public function canViewStudentProgress(): bool
    {
        return in_array($this, [self::ADMINISTRADOR, self::SECRETARIA, self::TUTOR, self::PROFESSOR], true);
    }
}
