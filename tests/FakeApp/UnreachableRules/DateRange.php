<?php

declare(strict_types=1);

namespace MyVendor\MyApp\UnreachableRules;

use Be\Framework\Attribute\Validate;
use DomainException;

/**
 * Neither $start nor $end leads to this class, so nothing would call the rule
 */
final class DateRange
{
    #[Validate]
    public function validateOrder(string $start, string $end): void
    {
        if ($start > $end) {
            throw new DomainException('The end is before the start');
        }
    }
}
