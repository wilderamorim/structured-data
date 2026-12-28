<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Laravel;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Http;

final class ValidateCommandTest extends TestCase
{
    /**
     * @return array{int, string}
     */
    private function check(string $source): array
    {
        $code = Artisan::call('structured-data:validate', ['source' => $source]);

        return [$code, Artisan::output()];
    }

    public function testPassesAValidFile(): void
    {
        [$code, $output] = $this->check(__DIR__ . '/fixtures/valid.html');

        self::assertSame(0, $code, $output);
        self::assertStringContainsString('0 errors', $output);
    }

    public function testFailsOnErrorsAndListsThem(): void
    {
        [$code, $output] = $this->check(__DIR__ . '/fixtures/invalid.json');

        self::assertSame(1, $code);
        self::assertStringContainsString('[error] datePublished:', $output);
        self::assertStringNotContainsString("\e", $output);
    }

    public function testDoesNotLetTheDataWriteToTheTerminal(): void
    {
        Http::fake(['*' => Http::response('{"@type":"Article","datePublished":"<fg=red>\u001b[2J"}')]);

        [$code, $output] = $this->check('https://acme.test/data');

        self::assertSame(1, $code);
        self::assertStringContainsString('<fg=red>', $output);
        self::assertStringNotContainsString("\e", $output);
    }

    public function testValidatesAFetchedPage(): void
    {
        Http::fake(['https://acme.test/page' => Http::response((string) file_get_contents(__DIR__ . '/fixtures/valid.html'))]);

        self::assertSame(0, $this->check('https://acme.test/page')[0]);
        Http::assertSentCount(1);
    }

    public function testFailsWhenThePageCannotBeFetched(): void
    {
        Http::fake([
            'https://acme.test/missing' => Http::response('', 404),
            'https://acme.test/down' => static fn() => throw new ConnectionException('Connection timed out'),
        ]);

        [$code, $output] = $this->check('https://acme.test/missing');
        self::assertSame(1, $code);
        self::assertStringContainsString('404', $output);

        [$code, $output] = $this->check('https://acme.test/down');
        self::assertSame(1, $code);
        self::assertStringContainsString('timed out', $output);
    }

    public function testReadsOnlyHttpUrlsAndFiles(): void
    {
        Http::fake();

        foreach (['ftp://acme.test/x', 'file:///etc/hostname', 'php://filter/resource=composer.json', '/no/such/file', __DIR__] as $source) {
            self::assertSame(1, $this->check($source)[0], $source);
        }

        Http::assertNothingSent();
    }

    public function testRefusesAFileThatIsTooLarge(): void
    {
        $file = (string) tempnam(sys_get_temp_dir(), 'sd');
        file_put_contents($file, str_repeat(' ', 10_000_001));

        try {
            [$code, $output] = $this->check($file);
        } finally {
            unlink($file);
        }

        self::assertSame(1, $code);
        self::assertStringContainsString('larger than', $output);
    }

    public function testFollowsFewRedirectsAndLimitsTheSizeOfTheResponse(): void
    {
        $socket = stream_socket_server('tcp://127.0.0.1:0');
        self::assertIsResource($socket);
        $address = (string) stream_socket_get_name($socket, false);
        fclose($socket);

        $server = proc_open(
            [PHP_BINARY, '-S', $address, __DIR__ . '/fixtures/server.php'],
            [1 => ['file', '/dev/null', 'w'], 2 => ['file', '/dev/null', 'w']],
            $pipes,
        );
        self::assertIsResource($server);

        try {
            for ($attempt = 0; $attempt < 100 && @file_get_contents("http://$address/page") === false; $attempt++) {
                usleep(20_000);
            }

            [$code, $output] = $this->check("http://$address/redirect/3");
            self::assertSame(0, $code, $output);
            self::assertStringNotContainsString('Invalid JSON-LD', $output);

            self::assertSame(1, $this->check("http://$address/redirect/4")[0]);
            self::assertSame(1, $this->check("http://$address/ftp")[0]);

            [$code, $output] = $this->check("http://$address/huge");
            self::assertSame(1, $code);
            self::assertStringContainsString('larger than', $output);
        } finally {
            proc_terminate($server);
            proc_close($server);
        }
    }
}
