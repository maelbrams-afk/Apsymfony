<?php

namespace App\Entity;

enum VehicleStatus: string
{
    case DISPONIBLE = 'DISPONIBLE';
    case EN_PRET = 'EN_PRET';
    case EN_ENTRETIEN = 'EN_ENTRETIEN';
}
