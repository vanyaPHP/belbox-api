<?php

declare(strict_types=1);

namespace App\Enums\System;

enum StorageCellType: string
{
    case Cell = 'cell';
    case Shelf = 'shelf';
    case Rack = 'rack';
}
