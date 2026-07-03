<?php

namespace App\Enums;

enum BusinessType: string
{
    case SoloProprietorship = 'solo_proprietorship';
    case Partnership = 'partnership';
    case PrivateLimited = 'private_limited';
    case Llp = 'llp';
    case Opc = 'opc';
    case PublicCompany = 'public_company';

    public function label(): string
    {
        return match ($this) {
            self::SoloProprietorship => 'Solo Pro.',
            self::Partnership => 'Partnership',
            self::PrivateLimited => 'Private Limited',
            self::Llp => 'LLP',
            self::Opc => 'OPC',
            self::PublicCompany => 'Public Company',
        };
    }
}
