<?php

declare(strict_types=1);

namespace TournayreLabs\Common\Exception\Loggable;

use TournayreLabs\Contracts\Exception\IdentifiedThrowableInterface;
use TournayreLabs\Contracts\Exception\LoggableThrowableFactoryInterface;
use TournayreLabs\Contracts\Exception\ThrowableInterface;

/**
 * Loggable bad method call exception with logger-aware factory helpers.
 */
final class BadMethodCallLoggableException extends \BadMethodCallException implements ThrowableInterface, IdentifiedThrowableInterface, LoggableThrowableFactoryInterface
{
    use LoggableThrowableTrait;
}
