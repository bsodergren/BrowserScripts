<?php
/**
 * personal Website for Video files.
 */

declare(strict_types=1);

namespace Tests\Polyfony;

use PHPUnit\Framework\TestCase;
use Models;
use Models\Emails;
use Models\Accounts;
use Polyfony\Security;

// those tests need to stricter and less dumb
final class SecurityTest extends TestCase
{
    public function testSomething(): void
    {
        $this->assertTrue(
            true,
        );
    }
}
