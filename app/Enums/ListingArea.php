<?php

namespace App\Enums;

enum ListingArea: string
{
    case NorthGate = 'north-gate';
    case SouthGate = 'south-gate';
    case RoadBlock = 'road-block';
    case IleshaRoad = 'ilesha-road';

    public function label(): string
    {
        return match ($this) {
            self::NorthGate => 'North gate',
            self::SouthGate => 'South gate',
            self::RoadBlock => 'Road block',
            self::IleshaRoad => 'Ilesha Road axis',
        };
    }
}
