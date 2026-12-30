<?php

declare(strict_types=1);

namespace MyVendor\MyApp\ReachableRules;

use Be\Framework\Attribute\Validate;
use DomainException;
use MyVendor\MyApp\SemanticVariables\Email;
use Ray\Di\Di\Inject;

final class EndDate extends AbstractDate
{
    /**
     * A rule of one value is given the value by position, so its name is free
     */
    #[Validate]
    public function validateGiven(string $date, #[Inject]
    Email $dependency,): void
    {
        if ($date === '') {
            throw new DomainException('The end is not given');
        }
    }

    /**
     * Not a rule
     */
    public function compare(string $a, string $b): bool
    {
        return $a === $b;
    }
}
