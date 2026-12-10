<?php

namespace App\Enums\Routing;

enum RoutingListStatus: string
{
    case Created = 'created';
    case InProgress = 'in_progress';
    case Completed = 'completed';

    public static function notCompletedStatuses(): array
    {
        return [
            self::Created,
            self::InProgress,
        ];
    }
}
