<?php

declare(strict_types=1);

namespace TournayreLabs\Tests\Unit\Common\Exception;

use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface as PsrLoggerInterface;
use TournayreLabs\Common\Exception\Loggable\RuntimeLoggableException;
use TournayreLabs\Common\Log\DefaultLogger;
use TournayreLabs\Contracts\Log\LoggerInterface;

final class LoggableExceptionTest extends TestCase
{
    public function testThrowLogsExceptionBeforeThrowingIt(): void
    {
        $logger = $this->createMock(LoggerInterface::class);
        $exception = RuntimeLoggableException::new($logger, 'Failure', 42, ['id' => 'abc']);

        $logger
            ->expects(self::once())
            ->method('exception')
            ->with($exception, ['id' => 'abc'])
        ;

        $this->expectExceptionObject($exception);

        $exception->throw();
    }

    public function testWithIdentifierPreservesLoggerContextAndPrevious(): void
    {
        $logger = $this->createMock(LoggerInterface::class);
        $previous = new \Exception('Previous');
        $exception = RuntimeLoggableException::new($logger, 'Failure', 42, ['source' => 'api'])
            ->withPrevious($previous)
            ->withIdentifier('operation.failed')
        ;

        self::assertSame('operation.failed', $exception->identifier());
        self::assertSame($previous, $exception->getPrevious());
    }

    public function testLoggerAddsExceptionIdentifierToContext(): void
    {
        $psrLogger = $this->createMock(PsrLoggerInterface::class);
        $exception = RuntimeLoggableException::new($this->createMock(LoggerInterface::class), 'Failure')
            ->withIdentifier('operation.failed')
        ;

        $psrLogger->expects(self::once())->method('error')->with('Failure', self::callback(
            static fn (array $context): bool => 'operation.failed' === $context['error_id']
                && $context['exception'] === $exception,
        ));

        (new DefaultLogger($psrLogger))->exception($exception, ['error_id' => 'context.value']);
    }

    public function testLoggerDoesNotAddIdentifierForNativeException(): void
    {
        $psrLogger = $this->createMock(PsrLoggerInterface::class);
        $exception = new \RuntimeException('Failure');

        $psrLogger->expects(self::once())->method('error')->with('Failure', self::callback(
            static fn (array $context): bool => !isset($context['error_id'])
                && $context['exception'] === $exception,
        ));

        (new DefaultLogger($psrLogger))->exception($exception);
    }
}
