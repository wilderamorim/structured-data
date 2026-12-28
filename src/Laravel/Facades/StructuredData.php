<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Laravel\Facades;

use ElePHPant\StructuredData\Graph;
use ElePHPant\StructuredData\Laravel\PageGraph;
use ElePHPant\StructuredData\Meta\Meta;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Recipes;
use Illuminate\Support\Facades\Facade;

/**
 * The structured data of the current page.
 *
 * @method static Recipes\Article article(array<array-key, mixed>|object|null $data = null)
 * @method static Recipes\BlogPost blogPost(array<array-key, mixed>|object|null $data = null)
 * @method static Recipes\NewsArticle newsArticle(array<array-key, mixed>|object|null $data = null)
 * @method static Recipes\Breadcrumb breadcrumb(array<array-key, mixed>|object|null $data = null)
 * @method static Recipes\WebSite website(array<array-key, mixed>|object|null $data = null)
 * @method static Recipes\Organization organization(array<array-key, mixed>|object|null $data = null)
 * @method static Recipes\ProfilePage profilePage(array<array-key, mixed>|object|null $data = null)
 * @method static Recipes\Person person(array<array-key, mixed>|object|null $data = null)
 * @method static Recipes\Review review(array<array-key, mixed>|object|null $data = null)
 * @method static Recipes\AggregateRating aggregateRating(array<array-key, mixed>|object|null $data = null)
 * @method static Recipes\MerchantReturnPolicy merchantReturnPolicy(array<array-key, mixed>|object|null $data = null)
 * @method static Recipes\ShippingPolicy shippingPolicy(array<array-key, mixed>|object|null $data = null)
 * @method static Recipes\LoyaltyProgram loyaltyProgram(array<array-key, mixed>|object|null $data = null)
 * @method static Recipes\Product product(array<array-key, mixed>|object|null $data = null)
 * @method static Recipes\ProductGroup productGroup(array<array-key, mixed>|object|null $data = null)
 * @method static Recipes\SoftwareApp softwareApp(array<array-key, mixed>|object|null $data = null)
 * @method static Recipes\LocalBusiness localBusiness(array<array-key, mixed>|object|null $data = null)
 * @method static Recipes\Restaurant restaurant(array<array-key, mixed>|object|null $data = null)
 * @method static Recipes\Service service(array<array-key, mixed>|object|null $data = null)
 * @method static Recipes\Event event(array<array-key, mixed>|object|null $data = null)
 * @method static Recipes\JobPosting jobPosting(array<array-key, mixed>|object|null $data = null)
 * @method static Recipes\EmployerRating employerRating(array<array-key, mixed>|object|null $data = null)
 * @method static Recipes\VacationRental vacationRental(array<array-key, mixed>|object|null $data = null)
 * @method static Recipes\Video video(array<array-key, mixed>|object|null $data = null)
 * @method static Recipes\ImageMetadata imageMetadata(array<array-key, mixed>|object|null $data = null)
 * @method static Recipes\CookingRecipe recipe(array<array-key, mixed>|object|null $data = null)
 * @method static Recipes\Movie movie(array<array-key, mixed>|object|null $data = null)
 * @method static Recipes\Carousel carousel(array<array-key, mixed>|object|null $data = null)
 * @method static Recipes\Course course(array<array-key, mixed>|object|null $data = null)
 * @method static Recipes\CourseList courseList(array<array-key, mixed>|object|null $data = null)
 * @method static Recipes\Dataset dataset(array<array-key, mixed>|object|null $data = null)
 * @method static Recipes\Quiz quiz(array<array-key, mixed>|object|null $data = null)
 * @method static Recipes\QaPage qaPage(array<array-key, mixed>|object|null $data = null)
 * @method static Recipes\DiscussionForum discussionForum(array<array-key, mixed>|object|null $data = null)
 * @method static Recipes\MathSolver mathSolver(array<array-key, mixed>|object|null $data = null)
 * @method static Recipes\Speakable speakable(array<array-key, mixed>|object|null $data = null)
 * @method static Recipes\BookFeed bookFeed(array<array-key, mixed>|object|null $data = null)
 * @method static Recipes\FaqPage faqPage(array<array-key, mixed>|object|null $data = null)
 * @method static Recipes\HowTo howTo(array<array-key, mixed>|object|null $data = null)
 * @method static Recipes\Organization publisher() the configured organization, to give to publisher()
 * @method static Meta meta(Recipes\Recipe<covariant Node>|array<array-key, mixed>|null $data = null) the head tags of
 *         the page, rendered by @metaTags
 * @method static PageGraph add(Node|Recipes\Recipe<covariant Node> ...$items)
 * @method static Graph graph()
 * @method static bool isEmpty()
 * @method static array<string, mixed> toArray()
 * @method static string toJson()
 * @method static string toScript(?string $nonce = null)
 *
 * @see PageGraph
 */
final class StructuredData extends Facade
{
    /** The page graph is replaced between requests, so it is not kept here. */
    protected static $cached = false;

    protected static function getFacadeAccessor(): string
    {
        return PageGraph::class;
    }
}
