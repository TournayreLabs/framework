<?php

declare(strict_types=1);

namespace TournayreLabs\Common\Exception\Loggable;

use TournayreLabs\Contracts\Exception\IdentifiedThrowableInterface;
use TournayreLabs\Contracts\Exception\ThrowableInterface;
use TournayreLabs\Contracts\Log\LoggerInterface;
use TournayreLabs\Primitives\String_;

/**
 * Trait implementing common functionality for loggable throwable objects.
 */
trait LoggableThrowableTrait
{
    private readonly string $throwableIdentifier;
    private readonly LoggerInterface $logger;

    /**
     * @var array<array-key, mixed>
     */
    private readonly array $context;

    /**
     * @param array<array-key, mixed> $context
     */
    public function __construct(LoggerInterface $logger, string $message = '', int $code = 0, ?\Throwable $previous = null, array $context = [], ?string $identifier = null)
    {
        $this->logger = $logger;
        $this->context = $context;
        $this->throwableIdentifier = self::identifierOrDefault($identifier);

        parent::__construct($message, $code, $previous);
    }

    /**
     * @param array<array-key, mixed> $context
     */
    public static function fromThrowable(LoggerInterface $logger, \Throwable $throwable, array $context = []): self
    {
        $exception = self::new($logger, $throwable->getMessage(), $throwable->getCode(), $context)
            ->withPrevious($throwable)
        ;

        return $throwable instanceof IdentifiedThrowableInterface
            ? $exception->withIdentifier($throwable->identifier())
            : $exception;
    }

    public function withPrevious(\Throwable $previous): self
    {
        return new self($this->logger, $this->message, $this->code, $previous, $this->context, $this->identifier());
    }

    /**
     * @param array<array-key, mixed> $context
     */
    public static function new(LoggerInterface $logger, string $message = '', int $code = 0, array $context = []): self
    {
        return new self($logger, $message, $code, null, $context);
    }

    public function identifier(): string
    {
        return $this->throwableIdentifier;
    }

    public function withIdentifier(string $identifier): self
    {
        return new self($this->logger, $this->message, $this->code, $this->getPrevious(), $this->context, $identifier);
    }

    private static function identifierOrDefault(?string $identifier): string
    {
        if (null === $identifier) {
            return self::class;
        }

        $value = String_::fromString($identifier)->trim()->toString();
        if ('' !== $value) {
            return $identifier;
        }

        throw new \InvalidArgumentException('Exception identifier cannot be empty.');
    }

    /**
     * @throws ThrowableInterface Always throws this throwable
     */
    public function throw(): void
    {
        $this->logger->exception($this, $this->context);

        throw $this;
    }
}
