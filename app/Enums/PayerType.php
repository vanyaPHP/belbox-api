<?php

declare(strict_types=1);

namespace App\Enums;

enum PayerType: string
{
    case Sender = 'sender';
    case Receiver = 'receiver';
}
