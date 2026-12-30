<?php

declare(strict_types=1);

namespace Be\Framework\Exception;

use InvalidArgumentException;
use ReflectionParameter;

use function array_keys;
use function get_object_vars;
use function implode;
use function sprintf;

/**
 * Thrown when an #[Input] parameter has no initialized public property of the same name in the previous object
 *
 * Input flows by name. A name that nothing carries is a mistake in one of the two classes, not a null.
 * A default value does not stand in for it: `string|null $note = null` would hide the same mistake.
 */
final class MissingInputProperty extends InvalidArgumentException
{
    public static function create(ReflectionParameter $param, object $current): self
    {
        $properties = array_keys(get_object_vars($current));

        return new self(sprintf(
            '#[Input] parameter "%s" in %s::%s gets no value: %s has no initialized public property of that name. ' .
            'It has: %s. A value that may be missing is a property that is null.',
            $param->getName(),
            $param->getDeclaringClass()?->getName() ?? 'Unknown',
            $param->getDeclaringFunction()->getName(),
            $current::class,
            $properties === [] ? '(none)' : implode(', ', $properties),
        ));
    }
}
