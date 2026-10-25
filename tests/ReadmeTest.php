<?php

declare(strict_types=1);

namespace Uru\Sdk\Tests;

use PHPUnit\Framework\TestCase;

final class ReadmeTest extends TestCase
{
    public function testTheReadmeShowsTheQuickstartExampleVerbatim(): void
    {
        $example = rtrim(file_get_contents(__DIR__ . '/../examples/quickstart.php'), "\n");
        $readme = file_get_contents(__DIR__ . '/../README.md');
        $this->assertStringContainsString("```php\n$example\n```", $readme);
    }
}
