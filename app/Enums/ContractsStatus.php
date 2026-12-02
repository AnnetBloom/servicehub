<?php

namespace App\Enums;

enum ContractsStatus: string
{
    case  DRAFT = 'draft';
    case ACTIVE = 'active';
    case EXPIRED = 'expired';
    case TERMINATED = 'terminated';
}
