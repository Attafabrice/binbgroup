<?php

namespace App\Enums;

enum DocumentType: string
{
    case Devis = 'devis';
    case Contrat = 'contrat';
    case Plan = 'plan';
    case Rapport = 'rapport';
    case Recu = 'recu';
    case PieceJustificative = 'piece_justificative';
    case Autre = 'autre';

    public function getLabel(): string{
        return match ($this) {
            self::Devis => 'Devis',
            self::Contrat => 'Contrat',
            self::Plan => 'Plan',
            self::Rapport => 'Rapport',
            self::Recu => 'Reçu',
            self::PieceJustificative => 'Pièce justificative',
            self::Autre => 'Autre',
        };
    }
}