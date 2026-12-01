<?php

declare(strict_types=1);

namespace TournayreLabs\Common\Exception;

use TournayreLabs\Contracts\Exception\IdentifiedThrowableInterface;
use TournayreLabs\Contracts\Exception\ThrowableFactoryInterface;
use TournayreLabs\Contracts\Exception\ThrowableInterface;

/**
 * Framework bad function call exception with throwable factory helpers.
 */
final class BadFunctionCallException extends \BadFunctionCallException implements ThrowableInterface, IdentifiedThrowableInterface, ThrowableFactoryInterface
{
    use ThrowableTrait;
}
