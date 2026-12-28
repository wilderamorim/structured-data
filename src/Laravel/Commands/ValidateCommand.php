<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Laravel\Commands;

use ElePHPant\StructuredData\Reader;
use ElePHPant\StructuredData\Validation\Validator;
use GuzzleHttp\Psr7\FnStream;
use GuzzleHttp\Psr7\Utils;
use Illuminate\Console\Command;
use Illuminate\Http\Client\Factory;
use RuntimeException;
use Symfony\Component\Console\Formatter\OutputFormatter;
use Throwable;

/**
 * Validates the JSON-LD of a page or a JSON file.
 */
final class ValidateCommand extends Command
{
    /** Seconds for each request, and for connecting. */
    private const TIMEOUT = 15;

    private const CONNECT_TIMEOUT = 5;

    private const MAX_REDIRECTS = 3;

    protected $signature = 'structured-data:validate {source : An http(s) URL or the path of an HTML or JSON file}';

    protected $description = 'Validate the structured data of a page or a file';

    public function handle(Factory $http): int
    {
        $source = $this->argument('source');

        try {
            $content = $this->read(is_string($source) ? $source : '', $http);
        } catch (Throwable $exception) {
            $this->error(self::printable($exception->getMessage()));

            return self::FAILURE;
        }

        $first = ltrim($content, "\u{FEFF} \t\r\n")[0] ?? '';
        $validator = new Validator();
        $report = $first === '{' || $first === '['
            ? $validator->validateJson($content)
            : $validator->validateHtml($content);

        foreach ($report->issues() as $issue) {
            $this->line(self::printable((string) $issue));
        }

        $this->line(sprintf(
            '%d errors, %d warnings, %d notices',
            count($report->errors()),
            count($report->warnings()),
            count($report->notices()),
        ));

        return $report->passes() ? self::SUCCESS : self::FAILURE;
    }

    private function read(string $source, Factory $http): string
    {
        if (preg_match('#^https?://#i', $source) === 1) {
            return $this->fetch($source, $http);
        }

        // Anything else with a scheme would be opened by a PHP stream wrapper.
        if (str_contains($source, '://')) {
            throw new RuntimeException('Only http and https URLs can be fetched.');
        }

        if (! is_file($source) || ! is_readable($source)) {
            throw new RuntimeException(sprintf('There is no readable file "%s".', $source));
        }

        return self::limited((string) file_get_contents($source, length: Reader::MAX_BYTES + 1));
    }

    /**
     * The URL was typed by whoever runs the command; the limits are against slow, endless or looping servers.
     */
    private function fetch(string $url, Factory $http): string
    {
        $buffer = Utils::tryFopen('php://temp', 'w+');
        $stream = Utils::streamFor($buffer);
        $size = 0;
        $tooLarge = false;
        // Writing less than was received aborts the transfer.
        $sink = FnStream::decorate($stream, [
            'write' => static function (string $data) use ($stream, &$size, &$tooLarge): int {
                $size += strlen($data);

                if ($size > Reader::MAX_BYTES) {
                    $tooLarge = true;

                    return 0;
                }

                return $stream->write($data);
            },
        ]);

        try {
            $response = $http->timeout(self::TIMEOUT)
                ->connectTimeout(self::CONNECT_TIMEOUT)
                ->withOptions([
                    'allow_redirects' => ['max' => self::MAX_REDIRECTS, 'protocols' => ['http', 'https']],
                    'sink' => $sink,
                    // The body of a redirect must not end up in front of the page.
                    'on_headers' => static function () use ($buffer, $stream, &$size): void {
                        ftruncate($buffer, 0);
                        $stream->rewind();
                        $size = 0;
                    },
                ])
                ->get($url);
        } catch (Throwable $exception) {
            // Guzzle only says that the body could not be written.
            self::refuseIf($tooLarge);

            throw new RuntimeException('The page could not be fetched: ' . $exception->getMessage(), previous: $exception);
        }

        self::refuseIf($tooLarge);

        if (! $response->successful()) {
            throw new RuntimeException(sprintf('The page could not be fetched: HTTP %d.', $response->status()));
        }

        return self::limited($response->body());
    }

    private static function limited(string $content): string
    {
        self::refuseIf(strlen($content) > Reader::MAX_BYTES);

        return $content;
    }

    private static function refuseIf(bool $tooLarge): void
    {
        if ($tooLarge) {
            throw new RuntimeException(sprintf('The input is larger than %d bytes.', Reader::MAX_BYTES));
        }
    }

    /**
     * Text from the data, without control characters or console formatting tags.
     */
    private static function printable(string $text): string
    {
        $text = mb_scrub($text, 'UTF-8');

        return OutputFormatter::escape((string) preg_replace('/\p{Cc}/u', ' ', $text));
    }
}
