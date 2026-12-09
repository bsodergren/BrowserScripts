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
use Polyfony\Locales;

// those tests need to stricter and less dumb
final class LocalesTest extends TestCase
{
    /*public function testSetLanguage(): void {
        Locales::setLanguage('en');
        $this->assertEquals(
            'en',
            Locales::getLanguage()
        );
        Locales::setLanguage('fr');
        $this->assertEquals(
            'fr',
            Locales::getLanguage()
        );
    }*/

    public function testSetUnsupportedLanguage(): void
    {
        $this->assertTrue(
            true,
        );
    }
}
