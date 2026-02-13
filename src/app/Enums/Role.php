<?php
namespace App\Enums;

enum Role: string {
    case Admin = 'Admin';
    case Formateur = 'Formateur';
    case Apprenant = 'Apprenant';

    public function isAdmin(): bool {
        return $this === self::Admin;
    }

    public function isFormateur(): bool {
        return $this === self::Formateur;
    }

    public function isApprenant(): bool {
        return $this === self::Apprenant;
    }
}
