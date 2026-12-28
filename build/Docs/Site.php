<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Build\Docs;

use ElePHPant\StructuredData\Graph;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Recipes\Person;
use ElePHPant\StructuredData\Recipes\Recipe;
use ElePHPant\StructuredData\Schema;
use ElePHPant\StructuredData\StructuredData;
use RuntimeException;

/**
 * The structured data of the documentation site, written by the package itself.
 */
final readonly class Site
{
    public const URL = 'https://wilderamorim.github.io/structured-data/';

    private const REPOSITORY = 'https://github.com/wilderamorim/structured-data';

    public function __construct(private string $root) {}

    /**
     * The JSON-LD of each page, indexed by the path of its file inside docs.
     */
    public function json(): string
    {
        $pages = [];

        foreach (['' => 'en-US', 'pt/' => 'pt-BR'] as $folder => $language) {
            $pages[$folder . 'index.md'] = self::home($folder, $language)->toJson();

            foreach (glob("{$this->root}/docs/{$folder}{guide,recipes}/*.md", GLOB_BRACE) ?: [] as $file) {
                $path = substr($file, strlen($this->root . '/docs/'));
                $pages[$path] = $this->page($path, $folder, $language)->toJson();
            }
        }

        return json_encode($pages, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) . "\n";
    }

    private static function home(string $folder, string $language): Graph
    {
        $site = StructuredData::website()
            ->url(self::URL . $folder)
            ->name('Structured Data')
            ->alternateName('elephpant/structured-data')
            ->language($language)
            ->publisher(self::author());
        $code = Schema::softwareSourceCode()
            ->id(self::URL . '#code')
            ->name('elephpant/structured-data')
            ->url(self::URL)
            ->codeRepository(self::REPOSITORY)
            ->programmingLanguage('PHP')
            ->license('https://opensource.org/license/mit')
            ->author(self::author()->node()->reference());

        return Graph::make()->add(...$site->graph()->nodes(), ...[$code]);
    }

    /**
     * @return Recipe<covariant Node>
     */
    private function page(string $path, string $folder, string $language): Recipe
    {
        $markdown = (string) file_get_contents($this->root . '/docs/' . $path);

        if (preg_match('~^description: (.+)$~m', $markdown, $description) !== 1) {
            throw new RuntimeException($path . ' has no description.');
        }

        // The upgrade guide is a file of the repository included in the page.
        if (preg_match('~^<!--@include: \.\./\.\./(UPGRADE\.md)-->$~m', $markdown, $included) === 1) {
            $markdown = (string) file_get_contents($this->root . '/' . $included[1]);
        }

        if (preg_match('~^# (.+)$~m', $markdown, $title) !== 1) {
            throw new RuntimeException($path . ' has no title.');
        }

        return StructuredData::article()
            ->with(static fn(Node $node): Node => $node->replaceTypes('TechArticle'))
            ->url(self::URL . substr($path, 0, -3))
            ->headline($title[1])
            ->description(trim($description[1], '"'))
            ->image(self::URL . 'og.png')
            ->language($language)
            ->author(self::author())
            ->breadcrumb(['Structured Data' => self::URL . $folder, $title[1] => null]);
    }

    private static function author(): Person
    {
        return StructuredData::person()
            ->id('https://github.com/wilderamorim#person')
            ->name('Wilder Amorim')
            ->url('https://github.com/wilderamorim');
    }
}
