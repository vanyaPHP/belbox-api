<?php

declare(strict_types=1);

namespace App\Enums\System;

enum LocationStatus: string
{
    case Draft = 'draft';
    case Active = 'active';
    case TemporaryClosed = ' temporary_closed';
    case Closed = ' closed';
}
