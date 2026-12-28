# Recipes

A recipe describes one kind of page: a main node with named setters, plus the nodes it brings along (publisher,
breadcrumb). `StructuredData::blogPost()` and friends are the entry points.

```php
$page = StructuredData::blogPost()
    ->url('https://site.com/blog/title')          // gives the node the id ".../title#blog-posting"
    ->headline('Title')
    ->author(name: 'Ann', url: 'https://site.com/ann')
    ->publisher(StructuredData::organization()->name('Acme')->url('https://site.com/'))
    ->breadcrumb(['Home' => 'https://site.com/', 'Title' => null]);

echo $page;            // one script element
$page->validate();     // Report
```

## How to add a recipe

1. Open the Google page of the feature and write `src/Validation/Rules/<profile>.php` (see the README there), with
   `source` and `checked`. Add only what the page says.
2. Write the failing test in `tests/Recipes/`: the JSON of the page's example through `assertRenders()`, and the report
   for missing values.
3. Add `src/Contracts/Has<Name>.php` with `to<Name>(): array`.
4. Add `src/Recipes/<Name>.php`:

```php
/**
 * @extends Recipe<Schema\Event>   // gives node() and with() their type
 */
final class Event extends Recipe
{
    use Names;

    public const PROFILE = 'event';

    public function startDate(DateTimeInterface|Stringable|string|null $date): static
    {
        return $this->put('startDate', $date);
    }

    protected static function contract(): string
    {
        return HasEvent::class;
    }

    protected function createNode(): Node
    {
        return Schema::event();
    }
}
```

5. Add the entry point to `src/StructuredData.php` and to the facade.
6. Document it: an example in `examples/recipes/`, the recipe in `build/Docs/Parts.php`, a page in `docs/recipes/` and in
   `docs/pt/recipes/`, both in the menu of `docs/.vitepress/config.mts`. Then run `composer docs`. The tests say what is
   missing.

## Rules for setters

- A public, non-static method with the return type `static` is a setter, and its name is a key of `from()`. Do not give
  that signature to anything else.
- Accept `null` and `''` and leave them out: values come from models. `0` and `false` are values.
- A number setter takes `int|string|null` (or `int|float|string|null`), never `?int`: a model's `''` would throw.
- Never fill in a value the caller did not give.
- `put()` replaces, `append()` accumulates (one value stays a value, several become a list).
- A method with several parameters is called from an array by parameter name (`'author' => ['name' => 'Ann']`), and once
  per item for a list if it has `#[Repeatable]`. Mark the ones that add on each call; the others reject a list. A variadic method receives the list.
- `filled()` builds a nested node from arguments and returns `null` when all are empty.

## Entities

For a property holding a person, organization or other entity, call `$this->links('property')` and pass objects through
`$this->resolveEntity()`, naming the model contracts and node types the property takes. When rendering, every entity with an id becomes a node of its own and the property gets a reference;
without an id it stays nested. Accept models only through their `Has*` contract, never through `__toString()`.

## Shared concerns

| Trait | Methods |
|---|---|
| `Authors` | `author()` |
| `Publisher` | `publisher()` |
| `Breadcrumbs` | `breadcrumb()` |
| `Images` | `image()` |
| `Creators` | `creator()` |
| `Videos` | the video nested in a recipe, step or post |
| `Speakables` | `speakable()` and `speakableXPath()` of articles |
| `Names` | `name()`, `alternateName()`, `description()` |
| `SameAs` | `sameAs()` |
| `InteractionStatistics` | `interactionStatistic()`, `agentInteractionStatistic()` |
| `ContactDetails` | `email()`, `telephone()`, `address()`, `contactPoint()` |
| `Offers` | `offer()` |
| `ProductDetails` | `brand()`, `color()`, `material()`, `pattern()`, `category()`, `audience()`, `adultContent()` |
| `Ratings` | `aggregateRating()` |
| `Reviews` | `review()` |
| `ItemReviewed` | `itemReviewed()` |
| `CommercePolicies` | `merchantReturnPolicy()`, `shippingPolicy()`, `loyaltyProgram()` |
| `Subtype` | `type()`: replaces the type with a more specific one, such as `Dentist` |

`url()`, `id()`, `node()`, `with()`, `graph()`, `validate()` and the rendering methods come from `Recipe`.

## Nested commerce nodes

`Commerce` builds the nodes that setters and `with()` need: `shippingDetails()`, `priceSpecification()`, `rating()`,
`monetaryAmount()`, `quantity()` and others.

## Extra nodes

To render nodes next to the main one, write a protected method returning a list of them and register it with
`$this->provides('methodName')`, from a setter or the constructor. Every registered method runs, so a recipe can add its
own nodes and still have a breadcrumb. `pageId()` gives such a node an id from the page URL.

## Lists, posts and feeds

`ListRecipe` is the base of `carousel()` and `courseList()`. `Posts` builds the answers and comments of question pages
and forums, `Books` the editions, actions and branches of the book feed, and `Duration` the ISO 8601 durations.
