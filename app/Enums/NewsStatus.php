<?php

declare(strict_types=1);

namespace App\Enums;

/**
 * A published item with a future time is "scheduled"; it is not a third status.
 */
enum NewsStatus: string
{
    case Draft = 'draft';
    case Published = 'published';
}
