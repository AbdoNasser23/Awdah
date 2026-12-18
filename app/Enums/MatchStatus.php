<?php

namespace App\Enums;

enum MatchStatus: string
{
    case Pending = 'pending';
    case Confirmed = 'confirmed';
    case Rejected = 'rejected';
    case ClosedByOther = 'closed_by_other';
}
