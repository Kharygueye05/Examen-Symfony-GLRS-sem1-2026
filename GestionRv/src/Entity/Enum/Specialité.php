<?php
namespace App\Entity\Enum;

enum Specialite: string
{
    case GENERALISTE = 'GENERALISTE';
    case OPHTALMOLOGUE = 'OPHTALMOLOGUE';
    case GYNECOLOGUE = 'GYNECOLOGUE';
}