<?php

declare(strict_types=1);

namespace MyVendor\MyApp\ReachableRules;

use Be\Framework\Attribute\Validate;
use DomainException;

/**
 * Not found by a name itself: its rule is called through EndDate
 */
abstract class AbstractDate
{
    #[Validate]
    public function validateOrder(string $startDate, string $endDate): void
    {
        if ($startDate > $endDate) {
            throw new DomainException('The end is before the start');
        }
    }
}
