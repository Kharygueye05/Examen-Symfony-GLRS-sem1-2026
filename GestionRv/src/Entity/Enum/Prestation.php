<?php
namespace App\Entity\Enum;

enum Prestation: string
{
    case ANALYSE = 'ANALYSE';
    case ECHOGRAPHIE = 'ECHOGRAPHIE';
    case RADIOGRAPHIE = 'RADIOGRAPHIE';
}