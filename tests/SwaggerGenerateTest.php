<?php

declare(strict_types=1);

namespace App\Tests;

use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Console\Tester\CommandTester;

final class SwaggerGenerateTest extends KernelTestCase
{
    public function testGeneratesOpenApiFilePerVersion(): void
    {
        self::bootKernel();
        $application = new Application(self::$kernel);
        $tester = new CommandTester($application->find('ov:swagger:generate'));

        $exitCode = $tester->execute([]);

        $projectDir = self::getContainer()->getParameter('kernel.project_dir');
        self::assertSame(0, $exitCode);
        self::assertFileExists($projectDir . '/public/openapi/api_v1.yaml');
        self::assertFileExists($projectDir . '/public/openapi/api_v2.yaml');
    }
}
