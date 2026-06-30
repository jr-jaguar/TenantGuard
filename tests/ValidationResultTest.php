<?php

declare(strict_types=1);

namespace Tests;

use App\Domain\Model\ValidationResult;
use PHPUnit\Framework\TestCase;

final class ValidationResultTest extends TestCase
{
    public function testSuccessHasNoErrors(): void
    {
        $result = ValidationResult::success();

        self::assertTrue($result->isValid());
        self::assertSame([], $result->getErrors());
    }

    public function testFailureCarriesProvidedErrors(): void
    {
        $result = ValidationResult::failure(['error one', 'error two']);

        self::assertFalse($result->isValid());
        self::assertSame(['error one', 'error two'], $result->getErrors());
    }

    public function testFailureRejectsEmptyErrorList(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        ValidationResult::failure([]);
    }
}
