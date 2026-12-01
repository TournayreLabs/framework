<?php

declare(strict_types=1);

namespace TournayreLabs\Contracts\Exception;

/**
 * Contract for throwables carrying a stable, filterable identifier.
 */
interface IdentifiedThrowableInterface
{
    public function identifier(): string;

    public function withIdentifier(string $identifier): self;
}
