<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Docs;

use ElePHPant\StructuredData\Build\Docs\Parts;
use PHPUnit\Framework\Assert;
use RuntimeException;

/**
 * Runs the PHP blocks of a Markdown page from top to bottom, as one script, and compares what they print with the
 * blocks that show it.
 *
 * - A json, html or text block after a php block shows what that php block prints.
 * - An HTML comment starting with "php" holds code that runs without being shown, such as the model an example uses.
 * - "php in Laravel" does the same for the application of the test, and a comment with "in Laravel" sends the block
 *   after it there, on a page that mixes code with and without Laravel.
 * - An HTML comment starting with "no-test:" says why the block after it is not run or compared.
 */
final class MarkdownPage
{
    private const SEPARATOR = "\0next block\0";

    /** @var list<array{line: int, code: string}> */
    private array $blocks = [];

    /** @var array<int, list<array{line: int, language: string, content: string}>> outputs by the position of their block */
    private array $outputs = [];

    /** @var list<string> the languages of the blocks marked with "no-test" */
    private array $skipped = [];

    /**
     * @param bool $laravel whether to take the code marked with "in Laravel", instead of the rest
     */
    public function __construct(string $markdown, private readonly string $name, bool $laravel = false)
    {
        $found = preg_match_all(
            '~^<!-- (?<comment>php(?: in Laravel)?\n|in Laravel |no-test:)(?<hidden>.*?)-->$|^(?<fence>`{3,})(?<language>[a-z]*)[^\n]*\n(?<content>.*?)^\k<fence>`*$~sm',
            $markdown,
            $matches,
            PREG_SET_ORDER | PREG_OFFSET_CAPTURE | PREG_UNMATCHED_AS_NULL,
        );
        $skip = false;
        $marked = false;

        foreach ($found === false ? [] : $matches as $match) {
            $line = substr_count($markdown, "\n", 0, $match[0][1]) + 1;

            $comment = trim($match['comment'][0] ?? '');

            if ($comment === 'no-test:' || $comment === 'in Laravel') {
                $skip = $skip || $comment === 'no-test:';
                $marked = $marked || $comment === 'in Laravel';

                continue;
            }

            $elsewhere = ($marked || $comment === 'php in Laravel') !== $laravel;
            $marked = false;
            $language = $comment === '' ? $match['language'][0] ?? '' : 'php';
            $content = $match['hidden'][0] ?? $match['content'][0] ?? '';

            if ($skip) {
                $this->skipped[] = $language;
                $skip = false;
            } elseif ($elsewhere) {
                continue;
            } elseif ($language === 'php') {
                $this->blocks[] = ['line' => $line, 'code' => $content];
            } elseif (in_array($language, ['json', 'html', 'text'], true)) {
                Assert::assertNotSame([], $this->blocks, sprintf('%s:%d shows an output before any code.', $name, $line));
                $this->outputs[count($this->blocks) - 1][] = ['line' => $line, 'language' => $language, 'content' => $content];
            }
        }
    }

    public static function fromFile(string $file, bool $laravel = false): self
    {
        return new self((string) file_get_contents($file), basename(dirname($file)) . '/' . basename($file), $laravel);
    }

    public function hasCode(): bool
    {
        return $this->blocks !== [];
    }

    /**
     * @return list<string>
     */
    public function skipped(): array
    {
        return $this->skipped;
    }

    /**
     * @param callable(string): string $run requires the file and returns what it printed
     */
    public function check(callable $run): void
    {
        $file = tempnam(sys_get_temp_dir(), 'docs');

        if ($file === false) {
            throw new RuntimeException('Cannot create a temporary file.');
        }

        file_put_contents($file, $this->script());

        try {
            $printed = explode(self::SEPARATOR, $run($file));
        } finally {
            unlink($file);
        }

        // One per block and what comes after the last separator, which is nothing.
        Assert::assertCount(count($this->blocks) + 1, $printed, $this->name . ' stopped before its end.');

        foreach ($this->outputs as $position => $outputs) {
            foreach ($outputs as ['line' => $line, 'language' => $language, 'content' => $expected]) {
                $actual = trim($printed[$position]);
                $expected = trim($expected);
                $message = sprintf('%s:%d does not show what its code prints.', $this->name, $line);

                if ($language === 'json') {
                    $actual = Parts::json($actual);
                    $expected = Parts::json($expected);
                }

                Assert::assertSame($expected, $actual, $message);
            }
        }
    }

    /**
     * The blocks as one script. The imports come first, once each, because each block repeats the ones it needs.
     */
    private function script(): string
    {
        $imports = [];
        $code = '';

        foreach ($this->blocks as ['line' => $line, 'code' => $block]) {
            $block = (string) preg_replace_callback('~^use [^(;]+;$~m', static function (array $import) use (&$imports): string {
                $imports[$import[0]] = true;

                return '';
            }, $block);
            // The pages say to put the file next to the vendor folder.
            $block = str_replace('__DIR__', var_export((string) realpath(__DIR__ . '/../..'), true), $block);
            $block = (string) preg_replace('~^<\?php$~m', '', $block);

            // A page with HTML after the code.
            if (str_contains($block, '?>')) {
                $block .= '<?php';
            }

            // A file that returns a value, such as a configuration file.
            if (preg_match('~^return ~m', $block) === 1) {
                $block = "\$returned = (static function (array \$scope) {\nextract(\$scope);\n{$block}\n})(get_defined_vars());";
            }

            $code .= sprintf("// %s:%d\n%s\necho %s;\n", $this->name, $line, trim($block), var_export(self::SEPARATOR, true));
        }

        return "<?php\n\n" . implode("\n", array_keys($imports)) . "\n\n" . $code;
    }
}
