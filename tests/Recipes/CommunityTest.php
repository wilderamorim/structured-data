<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Recipes;

use ElePHPant\StructuredData\Recipes\DiscussionForum;
use ElePHPant\StructuredData\Recipes\QaPage;
use ElePHPant\StructuredData\Schema;
use ElePHPant\StructuredData\StructuredData;
use ElePHPant\StructuredData\Validation\Validator;
use InvalidArgumentException;
use ReflectionMethod;
use ReflectionParameter;

final class CommunityTest extends RecipeTestCase
{
    public function testQuiz(): void
    {
        $quiz = StructuredData::quiz()
            ->about('Cell Transport')
            ->educationalSubject('Biology')
            ->flashcard('This is some fact about receptor molecules.', 'receptor molecules')
            ->flashcard('This is some fact about the cell membrane.', 'cell membrane');

        self::assertRenders(<<<'JSON'
            {
              "@context": "https://schema.org",
              "@type": "Quiz",
              "about": {"@type": "Thing", "name": "Cell Transport"},
              "educationalAlignment": {"@type": "AlignmentObject", "alignmentType": "educationalSubject", "targetName": "Biology"},
              "hasPart": [
                {"@type": "Question", "eduQuestionType": "Flashcard", "text": "This is some fact about receptor molecules.",
                 "acceptedAnswer": {"@type": "Answer", "text": "receptor molecules"}},
                {"@type": "Question", "eduQuestionType": "Flashcard", "text": "This is some fact about the cell membrane.",
                 "acceptedAnswer": {"@type": "Answer", "text": "cell membrane"}}
              ]
            }
            JSON, $quiz);

        self::assertSame([], self::errors($quiz->validate()));
        self::assertSame(['missing_required hasPart'], self::errors(StructuredData::quiz()->validate()));
        self::assertContains(
            'missing_required hasPart.acceptedAnswer',
            self::errors(StructuredData::quiz()->flashcard('Question only')->validate()),
        );
    }

    public function testQaPage(): void
    {
        $page = StructuredData::qaPage()
            ->question('How many ounces are there in a pound?')
            ->text('I have taken up a new interest in baking.')
            ->answerCount(3)
            ->upvoteCount(26)
            ->datePublished('2024-02-14T15:34-05:00')
            ->author('Mary Stone', 'https://example.com/profiles/mary-stone')
            ->acceptedAnswer(
                '1 pound (lb) is equal to 16 ounces (oz).',
                1337,
                'https://example.com/question1#acceptedAnswer',
                '2024-02-14T16:34-05:00',
                'Julius Fernandez',
            )
            ->suggestedAnswer(
                'I think 18.',
                0,
                author: 'Joe Cobb',
                comments: [['text' => 'Not fluid ounces.', 'author' => 'Mary Stone']],
            );

        self::assertSame('QAPage', self::at($page, '@type'));
        self::assertSame(1337, self::at($page, 'mainEntity.acceptedAnswer.upvoteCount'));
        self::assertSame(0, self::at($page, 'mainEntity.suggestedAnswer.upvoteCount'));
        self::assertSame('Mary Stone', self::at($page, 'mainEntity.suggestedAnswer.comment.author.name'));
        self::assertSame([], self::errors($page->validate()));
    }

    public function testQaPageRules(): void
    {
        self::assertSame(['missing_required mainEntity'], self::errors(StructuredData::qaPage()->validate()));
        self::assertEqualsCanonicalizing(
            ['missing_required mainEntity.answerCount'],
            self::errors(StructuredData::qaPage()->question('Why?')->validate()),
        );
        self::assertSame([], self::errors(StructuredData::qaPage()->question('Why?')->answerCount(0)->validate()));
        self::assertEqualsCanonicalizing([
            'missing_one_of mainEntity.acceptedAnswer|mainEntity.suggestedAnswer',
        ], self::errors(StructuredData::qaPage()->question('Why?')->answerCount('2')->validate()));
        self::assertEqualsCanonicalizing(
            ['missing_required mainEntity.acceptedAnswer.text', 'invalid_date mainEntity.acceptedAnswer.datePublished'],
            self::errors(StructuredData::qaPage()->question('Why?')->answerCount(1)
                ->acceptedAnswer(upvotes: 1, datePublished: '14/02/2024')->validate()),
        );
    }

    public function testDiscussionForum(): void
    {
        $post = StructuredData::discussionForum()
            ->url('https://example.com/post/very-popular-thread')
            ->headline('I went to the concert!')
            ->text('Look at how cool this concert was!')
            ->author(name: 'Katie Pope', url: 'https://example.com/user/katie-pope')
            ->datePublished('2024-03-01T08:34:34+02:00')
            ->interactionStatistic('LikeAction', 27)
            ->comment("Who's the person you're with?", 'Saul Douglas', '2024-03-01T09:46:02+02:00')
            ->comment('My mom.', 'Katie Pope', '2024-03-01T09:50:25+02:00', likes: 7);

        self::assertSame('DiscussionForumPosting', self::at($post, '@type'));
        self::assertSame(7, self::at($post, 'comment.1.interactionStatistic.userInteractionCount'));
        self::assertSame([], self::errors($post->validate()));
    }

    public function testDiscussionRules(): void
    {
        self::assertEqualsCanonicalizing([
            'missing_required author',
            'missing_required datePublished',
            'missing_one_of text|image|video|url',
        ], self::errors(StructuredData::discussionForum()->headline('A')->validate()));

        $post = StructuredData::discussionForum()->text('A')->author('Ann')->datePublished('2024-03-01')
            ->comment(author: 'Bob', url: 'https://e.com/c');

        self::assertEqualsCanonicalizing([
            'missing_required comment.datePublished',
            'missing_one_of comment.text|comment.image|comment.video',
        ], self::errors($post->validate()));

        // A deleted comment keeps its place without its content.
        $deleted = StructuredData::discussionForum()->text('A')->author('Ann')->datePublished('2024-03-01')
            ->comment(author: 'Bob', datePublished: '2024-03-02', creativeWorkStatus: 'Deleted');

        self::assertSame([], self::errors($deleted->validate()));
    }

    public function testSocialMediaPostingAndBlogPostingKeepTheirRules(): void
    {
        $post = StructuredData::discussionForum()->type('SocialMediaPosting');

        self::assertContains('missing_required author', self::errors($post->validate()));
        self::assertNotContains('profile_mismatch ', self::errors($post->validate()));
        self::assertContains('missing_required author', self::errors((new Validator())->validate($post->node())));
        self::assertSame([], self::errors((new Validator())->validate(Schema::blogPosting()->set('headline', 'A'))));
    }

    public function testUnknownCommentKey(): void
    {
        $this->expectException(InvalidArgumentException::class);
        StructuredData::discussionForum()->comment(replies: [['txt' => 'A']]);
    }

    public function testQuestionRecommendations(): void
    {
        $warnings = self::warnings(StructuredData::qaPage()->question('Why?')->answerCount(0)->validate());

        self::assertContains('missing_recommended mainEntity.text', $warnings);
        self::assertContains('missing_recommended mainEntity.upvoteCount', $warnings);
    }

    public function testCommentTakesTheSameArgumentsOnQuestionsAndForums(): void
    {
        $arguments = ['Nice', 'Ann', '2024-03-01T09:46:02+02:00', 'https://example.com/c1'];
        $page = StructuredData::qaPage()->comment(...$arguments);
        $post = StructuredData::discussionForum()->comment(...$arguments);

        self::assertSame('https://example.com/c1', self::at($page, 'mainEntity.comment.url'));
        self::assertSame(self::at($post, 'comment'), self::at($page, 'mainEntity.comment'));

        $names = static fn(string $class): array => array_map(
            static fn(ReflectionParameter $parameter): string => $parameter->getName(),
            (new ReflectionMethod($class, 'comment'))->getParameters(),
        );
        self::assertSame($names(DiscussionForum::class), $names(QaPage::class));
    }
}
