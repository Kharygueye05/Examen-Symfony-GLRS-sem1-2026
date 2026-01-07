<?php
namespace App\Entity\Enum;

enum StatutRV: string
{
    case EN_ATTENTE = 'EN_ATTENTE';
    case VALIDE = 'VALIDE';
    case ANNULE = 'ANNULE';
}