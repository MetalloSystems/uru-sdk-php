<?php

declare(strict_types=1);

namespace Uru\Sdk\Tests;

use PHPUnit\Framework\TestCase;

/** Runs examples/quickstart.php, the README's example, against a stand-in control plane. */
final class QuickstartTest extends TestCase
{
    /** @var resource */
    private $server;
    private int $port;

    protected function setUp(): void
    {
        // The system picks a free port; it is closed again for the built-in server to take.
        $probe = stream_socket_server('tcp://127.0.0.1:0');
        $port = $this->port = (int) substr(strrchr(stream_socket_get_name($probe, false), ':'), 1);
        fclose($probe);
        $this->server = proc_open(
            [PHP_BINARY, '-S', "127.0.0.1:$port", __DIR__ . '/fake-uru-router.php'],
            [1 => ['file', '/dev/null', 'w'], 2 => ['file', '/dev/null', 'w']],
            $pipes,
            null,
            ['PHP_CLI_SERVER_WORKERS' => '2'] + getenv()
        );
        for ($i = 0; $i < 50 && !@fsockopen('127.0.0.1', $port); $i++) {
            usleep(100000);
        }
        putenv("URU_URL=http://127.0.0.1:$port");
        putenv('URU_CLIENT_ID=sa-id');
        putenv('URU_CLIENT_SECRET=sa-secret');
    }

    protected function tearDown(): void
    {
        @unlink(sys_get_temp_dir() . '/fake-uru-deleted-' . $this->port);
        proc_terminate($this->server);
        proc_close($this->server);
    }

    public function testTheExampleCreatesReadsAndDeletesAVm(): void
    {
        // The example finds vendor/ from where it runs, as a user's project does.
        $cwd = getcwd();
        chdir(dirname((new \ReflectionClass(\Composer\Autoload\ClassLoader::class))->getFileName(), 3));
        ob_start();
        try {
            include __DIR__ . '/../examples/quickstart.php';
        } finally {
            $output = ob_get_clean();
            chdir($cwd);
        }
        $this->assertSame("quickstart stopped\nquickstart deleted\n", $output);
    }
}
