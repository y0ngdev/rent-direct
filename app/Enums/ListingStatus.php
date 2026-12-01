<?php

namespace App\Enums;

enum ListingStatus: string
{
    case Available = 'available';
    case Rented = 'rented';

    public function label(): string
    {
        return match ($this) {
            self::Available => 'Available',
            self::Rented => 'Rented',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Available => 'green',
            self::Rented => 'zinc',
        };
    }
}
