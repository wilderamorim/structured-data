---
description: Coloque vários nós numa página e ligue uns aos outros com identificadores.
---

# Grafos e @id

Uma página costuma falar de mais de uma coisa: o artigo, a empresa que publica, a trilha de navegação. Em JSON-LD elas
vão juntas numa lista chamada `@graph`.

As receitas fazem isso por você. Quando você informa o endereço de quem publica um artigo, a empresa vira um nó próprio
e o artigo aponta para ele:

```php
use ElePHPant\StructuredData\StructuredData;

$store = StructuredData::organization()->url('https://example.com/')->name('Example Magazine');

echo StructuredData::article()
    ->url('https://example.com/guides/shoes')
    ->headline('How to choose running shoes')
    ->publisher($store);
```

```json
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "Article",
      "@id": "https://example.com/guides/shoes#article",
      "url": "https://example.com/guides/shoes",
      "headline": "How to choose running shoes",
      "publisher": {
        "@id": "https://example.com/#organization"
      }
    },
    {
      "@type": "Organization",
      "@id": "https://example.com/#organization",
      "url": "https://example.com/",
      "name": "Example Magazine"
    }
  ]
}
```

## O que é `@id`

Um nome para o nó, escrito como URL. Os programas não abrem esse endereço. Ele permite que um nó diga "quem publica é
aquele ali" em vez de repetir tudo. Use um endereço do seu site e mantenha o mesmo em todas as páginas.

`url()` cria um a partir do endereço e do tipo: `https://example.com/#organization`. Para escolher, chame `id()`. Sem
URL não há identificador, porque o pacote não inventa um.

## Monte um grafo

```php
use ElePHPant\StructuredData\Graph;
use ElePHPant\StructuredData\Schema;

$person = Schema::person()->id('https://example.com/#ann')->name('Ann Lee');

$book = Schema::book()
    ->name('The Long Run')
    ->author($person->reference()); // só {"@id": "https://example.com/#ann"}

echo Graph::make()->add($book, $person);
```

```json
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "Book",
      "name": "The Long Run",
      "author": {
        "@id": "https://example.com/#ann"
      }
    },
    {
      "@type": "Person",
      "@id": "https://example.com/#ann",
      "name": "Ann Lee"
    }
  ]
}
```

Um grafo recebe nós. Para incluir uma receita, passe os nós do grafo dela:

```php
use ElePHPant\StructuredData\Graph;
use ElePHPant\StructuredData\StructuredData;

$site = StructuredData::website()->url('https://example.com/')->name('Example Magazine');
$breadcrumb = StructuredData::breadcrumb()->trail(['Home' => 'https://example.com/', 'Guides' => null]);

$graph = Graph::make()->add(...$site->graph()->nodes(), ...$breadcrumb->graph()->nodes());
```

No Laravel, `StructuredData::add()` aceita receitas e nós, e faz isso por você.

## O mesmo `@id` duas vezes

Nós com o mesmo `@id` viram um só. As propriedades são somadas e, quando os dois têm a mesma, vale a última. Um valor
vazio nunca apaga um preenchido. Os objetos que você incluiu não mudam.

```php
use ElePHPant\StructuredData\Graph;
use ElePHPant\StructuredData\Schema;

echo Graph::make()->add(
    Schema::organization()->id('https://example.com/#org')->name('Example')->email('old@example.com'),
    Schema::organization()->id('https://example.com/#org')->email('hello@example.com'),
);
```

```json
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "@id": "https://example.com/#org",
  "name": "Example",
  "email": "hello@example.com"
}
```

Um elemento com tudo, como acima, ou vários elementos separados: o Google aceita os dois.
