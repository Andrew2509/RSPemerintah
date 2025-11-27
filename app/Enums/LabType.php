<?php

namespace App\Enums;

enum LabType: string
{
    case INTERNAL = 'internal';
    case EXTERNAL = 'external';

    public function label(): string
    {
        return match($this) {
            self::INTERNAL => 'Lab Internal',
            self::EXTERNAL => 'Lab Rujukan Eksternal',
        };
    }
}
