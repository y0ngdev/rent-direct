<?php

namespace App\Enums;

enum ListingType: string
{
    case SelfCon = 'self-con';
    case SharedRoom = 'shared-room';
    case OneBedroom = 'one-bedroom';

    public function label(): string
    {
        return match ($this) {
            self::SelfCon => 'Self-con',
            self::SharedRoom => 'Shared room',
            self::OneBedroom => '1-bedroom flat',
        };
    }
}
