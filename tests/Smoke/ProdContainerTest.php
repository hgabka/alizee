<?php

namespace App\Tests\Smoke;

use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

/**
 * A service which is wired only in the other environments shows up at the deploy at the latest: better here.
 * It does not touch the database (the prod environment uses the real one).
 *
 * @coversNothing
 */
class ProdContainerTest extends KernelTestCase
{
    public function testTheContainerOfProdCompiles(): void
    {
        $kernel = self::bootKernel(['environment' => 'prod', 'debug' => true]);

        $this->assertSame('prod', $kernel->getEnvironment());
    }
}
