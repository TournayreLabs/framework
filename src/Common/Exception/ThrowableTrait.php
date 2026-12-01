<?php

declare(strict_types=1);

namespace TournayreLabs\Common\Exception;

use TournayreLabs\Contracts\Exception\IdentifiedThrowableInterface;
use TournayreLabs\Contracts\Exception\ThrowableInterface;
use TournayreLabs\Primitives\String_;

/**
 * Trait implementing common functionality for throwable objects.
 *
 * This trait provides implementations for the methods required by ThrowableInterface.
 * It can be used by exception classes to avoid code duplication.
 */
trait ThrowableTrait
{
    private readonly string $throwableIdentifier;

    public function __construct(string $message = '', int $code = 0, ?\Throwable $previous = null, string $identifier = '')
    {
        $this->throwableIdentifier = '' === $identifier ? self::class : $identifier;

        parent::__construct($message, $code, $previous);
    }

    /**
     * Creates a new instance from an existing throwable.
     *
     * @param \Throwable $throwable The original throwable to convert
     *
     * @return self The new throwable instance
     */
    public static function fromThrowable(\Throwable $throwable): self
    {
        $exception = self::new($throwable->getMessage(), $throwable->getCode())
            ->withPrevious($throwable)
        ;

        return $throwable instanceof IdentifiedThrowableInterface
            ? $exception->withIdentifier($throwable->identifier())
            : $exception;
    }

    /**
     * Sets the previous throwable.
     *
     * @param \Throwable $previous The previous throwable
     *
     * @return self A new instance with the previous throwable set
     */
    public function withPrevious(\Throwable $previous): self
    {
        return new self($this->message, $this->code, $previous, $this->identifier());
    }

    /**
     * Creates a new instance of the throwable.
     *
     * @param string $message The exception message
     * @param int    $code    The exception code
     *
     * @return self The new throwable instance
     */
    public static function new(string $message = '', int $code = 0): self
    {
        return new self($message, $code);
    }

    public function identifier(): string
    {
        return $this->throwableIdentifier;
    }

    public function withIdentifier(string $identifier): self
    {
        if ('' === String_::fromString($identifier)->trim()->toString()) {
            throw InvalidArgumentException::new('Exception identifier cannot be empty.');
        }

        return new self($this->message, $this->code, $this->getPrevious(), $identifier);
    }

    /**
     * @throws ThrowableInterface Always throws this throwable
     */
    public function throw(): void
    {
        throw $this;
    }
}
