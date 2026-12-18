<?php

namespace App\Enums;

enum ReportType: string
{
    case Missing = 'missing';
    case Found = 'found';

    public function codeLetter(): string
    {
        return match ($this) {
            self::Missing => 'M',
            self::Found => 'F',
        };
    }
}
