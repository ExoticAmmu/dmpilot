<?php

declare(strict_types=1);

namespace App\Enums;

enum ApiErrorKind: string
{
    case Token = 'token';
    case Permission = 'permission';
    case RateLimit = 'rate_limit';
    case Permanent = 'permanent';
    case Transient = 'transient';
}
