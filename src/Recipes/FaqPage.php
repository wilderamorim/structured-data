<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes;

use ElePHPant\StructuredData\Contracts\HasFaqPage;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Recipes\Concerns\Breadcrumbs;
use ElePHPant\StructuredData\Recipes\Concerns\Names;
use ElePHPant\StructuredData\Schema;

/**
 * Frequently asked questions.
 *
 * Google removed the FAQ rich result: it was limited to government and health sites in August 2023 and stopped being
 * shown on May 7, 2026. The markup is still valid schema.org for other consumers.
 *
 * @extends Recipe<Schema\FAQPage>
 */
final class FaqPage extends Recipe
{
    use Breadcrumbs;
    use Names;

    public const PROFILE = 'faq-page';

    /**
     * Call it once per question. The answer may contain simple HTML.
     */
    #[Repeatable]
    public function question(?string $question = null, ?string $answer = null): static
    {
        if (($question ?? '') === '' && ($answer ?? '') === '') {
            return $this;
        }

        return $this->append('mainEntity', Schema::question()
            ->set('name', $question)
            ->set('acceptedAnswer', self::filled(Schema::answer(), ['text' => $answer])));
    }

    protected static function contract(): string
    {
        return HasFaqPage::class;
    }

    protected function createNode(): Node
    {
        return Schema::fAQPage();
    }
}
