<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData;

use ElePHPant\StructuredData\Meta\Meta;

/**
 * The recipes: one entry point for each kind of page.
 *
 * For any other schema.org type, use Schema.
 */
final class StructuredData
{
    /**
     * The head tags of a page without a recipe. For one with a recipe, call meta() on it.
     */
    public static function meta(): Meta
    {
        return new Meta();
    }

    /**
     * @param array<array-key, mixed>|object|null $data see Recipe::from()
     */
    public static function article(array|object|null $data = null): Recipes\Article
    {
        return Recipes\Article::from($data);
    }

    /**
     * @param array<array-key, mixed>|object|null $data see Recipe::from()
     */
    public static function blogPost(array|object|null $data = null): Recipes\BlogPost
    {
        return Recipes\BlogPost::from($data);
    }

    /**
     * @param array<array-key, mixed>|object|null $data see Recipe::from()
     */
    public static function newsArticle(array|object|null $data = null): Recipes\NewsArticle
    {
        return Recipes\NewsArticle::from($data);
    }

    /**
     * @param array<array-key, mixed>|object|null $data see Recipe::from()
     */
    public static function breadcrumb(array|object|null $data = null): Recipes\Breadcrumb
    {
        return Recipes\Breadcrumb::from($data);
    }

    /**
     * @param array<array-key, mixed>|object|null $data see Recipe::from()
     */
    public static function website(array|object|null $data = null): Recipes\WebSite
    {
        return Recipes\WebSite::from($data);
    }

    /**
     * @param array<array-key, mixed>|object|null $data see Recipe::from()
     */
    public static function organization(array|object|null $data = null): Recipes\Organization
    {
        return Recipes\Organization::from($data);
    }

    /**
     * @param array<array-key, mixed>|object|null $data see Recipe::from()
     */
    public static function profilePage(array|object|null $data = null): Recipes\ProfilePage
    {
        return Recipes\ProfilePage::from($data);
    }

    /**
     * @param array<array-key, mixed>|object|null $data see Recipe::from()
     */
    public static function person(array|object|null $data = null): Recipes\Person
    {
        return Recipes\Person::from($data);
    }

    /**
     * @param array<array-key, mixed>|object|null $data see Recipe::from()
     */
    public static function review(array|object|null $data = null): Recipes\Review
    {
        return Recipes\Review::from($data);
    }

    /**
     * @param array<array-key, mixed>|object|null $data see Recipe::from()
     */
    public static function aggregateRating(array|object|null $data = null): Recipes\AggregateRating
    {
        return Recipes\AggregateRating::from($data);
    }

    /**
     * @param array<array-key, mixed>|object|null $data see Recipe::from()
     */
    public static function merchantReturnPolicy(array|object|null $data = null): Recipes\MerchantReturnPolicy
    {
        return Recipes\MerchantReturnPolicy::from($data);
    }

    /**
     * @param array<array-key, mixed>|object|null $data see Recipe::from()
     */
    public static function shippingPolicy(array|object|null $data = null): Recipes\ShippingPolicy
    {
        return Recipes\ShippingPolicy::from($data);
    }

    /**
     * @param array<array-key, mixed>|object|null $data see Recipe::from()
     */
    public static function loyaltyProgram(array|object|null $data = null): Recipes\LoyaltyProgram
    {
        return Recipes\LoyaltyProgram::from($data);
    }

    /**
     * @param array<array-key, mixed>|object|null $data see Recipe::from()
     */
    public static function product(array|object|null $data = null): Recipes\Product
    {
        return Recipes\Product::from($data);
    }

    /**
     * @param array<array-key, mixed>|object|null $data see Recipe::from()
     */
    public static function productGroup(array|object|null $data = null): Recipes\ProductGroup
    {
        return Recipes\ProductGroup::from($data);
    }

    /**
     * @param array<array-key, mixed>|object|null $data see Recipe::from()
     */
    public static function softwareApp(array|object|null $data = null): Recipes\SoftwareApp
    {
        return Recipes\SoftwareApp::from($data);
    }

    /**
     * @param array<array-key, mixed>|object|null $data see Recipe::from()
     */
    public static function localBusiness(array|object|null $data = null): Recipes\LocalBusiness
    {
        return Recipes\LocalBusiness::from($data);
    }

    /**
     * @param array<array-key, mixed>|object|null $data see Recipe::from()
     */
    public static function restaurant(array|object|null $data = null): Recipes\Restaurant
    {
        return Recipes\Restaurant::from($data);
    }

    /**
     * @param array<array-key, mixed>|object|null $data see Recipe::from()
     */
    public static function service(array|object|null $data = null): Recipes\Service
    {
        return Recipes\Service::from($data);
    }

    /**
     * @param array<array-key, mixed>|object|null $data see Recipe::from()
     */
    public static function event(array|object|null $data = null): Recipes\Event
    {
        return Recipes\Event::from($data);
    }

    /**
     * @param array<array-key, mixed>|object|null $data see Recipe::from()
     */
    public static function jobPosting(array|object|null $data = null): Recipes\JobPosting
    {
        return Recipes\JobPosting::from($data);
    }

    /**
     * @param array<array-key, mixed>|object|null $data see Recipe::from()
     */
    public static function employerRating(array|object|null $data = null): Recipes\EmployerRating
    {
        return Recipes\EmployerRating::from($data);
    }

    /**
     * @param array<array-key, mixed>|object|null $data see Recipe::from()
     */
    public static function vacationRental(array|object|null $data = null): Recipes\VacationRental
    {
        return Recipes\VacationRental::from($data);
    }

    /**
     * @param array<array-key, mixed>|object|null $data see Recipe::from()
     */
    public static function video(array|object|null $data = null): Recipes\Video
    {
        return Recipes\Video::from($data);
    }

    /**
     * @param array<array-key, mixed>|object|null $data see Recipe::from()
     */
    public static function imageMetadata(array|object|null $data = null): Recipes\ImageMetadata
    {
        return Recipes\ImageMetadata::from($data);
    }

    /**
     * A cooking recipe.
     *
     * @param array<array-key, mixed>|object|null $data see Recipe::from()
     */
    public static function recipe(array|object|null $data = null): Recipes\CookingRecipe
    {
        return Recipes\CookingRecipe::from($data);
    }

    /**
     * @param array<array-key, mixed>|object|null $data see Recipe::from()
     */
    public static function movie(array|object|null $data = null): Recipes\Movie
    {
        return Recipes\Movie::from($data);
    }

    /**
     * @param array<array-key, mixed>|object|null $data see Recipe::from()
     */
    public static function carousel(array|object|null $data = null): Recipes\Carousel
    {
        return Recipes\Carousel::from($data);
    }

    /**
     * @param array<array-key, mixed>|object|null $data see Recipe::from()
     */
    public static function course(array|object|null $data = null): Recipes\Course
    {
        return Recipes\Course::from($data);
    }

    /**
     * @param array<array-key, mixed>|object|null $data see Recipe::from()
     */
    public static function courseList(array|object|null $data = null): Recipes\CourseList
    {
        return Recipes\CourseList::from($data);
    }

    /**
     * @param array<array-key, mixed>|object|null $data see Recipe::from()
     */
    public static function dataset(array|object|null $data = null): Recipes\Dataset
    {
        return Recipes\Dataset::from($data);
    }

    /**
     * @param array<array-key, mixed>|object|null $data see Recipe::from()
     */
    public static function quiz(array|object|null $data = null): Recipes\Quiz
    {
        return Recipes\Quiz::from($data);
    }

    /**
     * @param array<array-key, mixed>|object|null $data see Recipe::from()
     */
    public static function qaPage(array|object|null $data = null): Recipes\QaPage
    {
        return Recipes\QaPage::from($data);
    }

    /**
     * @param array<array-key, mixed>|object|null $data see Recipe::from()
     */
    public static function discussionForum(array|object|null $data = null): Recipes\DiscussionForum
    {
        return Recipes\DiscussionForum::from($data);
    }

    /**
     * @param array<array-key, mixed>|object|null $data see Recipe::from()
     */
    public static function mathSolver(array|object|null $data = null): Recipes\MathSolver
    {
        return Recipes\MathSolver::from($data);
    }

    /**
     * @param array<array-key, mixed>|object|null $data see Recipe::from()
     */
    public static function speakable(array|object|null $data = null): Recipes\Speakable
    {
        return Recipes\Speakable::from($data);
    }

    /**
     * @param array<array-key, mixed>|object|null $data see Recipe::from()
     */
    public static function bookFeed(array|object|null $data = null): Recipes\BookFeed
    {
        return Recipes\BookFeed::from($data);
    }

    /**
     * @param array<array-key, mixed>|object|null $data see Recipe::from()
     */
    public static function faqPage(array|object|null $data = null): Recipes\FaqPage
    {
        return Recipes\FaqPage::from($data);
    }

    /**
     * @param array<array-key, mixed>|object|null $data see Recipe::from()
     */
    public static function howTo(array|object|null $data = null): Recipes\HowTo
    {
        return Recipes\HowTo::from($data);
    }
}
