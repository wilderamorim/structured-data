---
description: Confira os seus dados estruturados, ou os de qualquer página, com as regras do Google, e leia o relatório.
---

# Validação

`validate()` compara os dados com as regras da documentação do Google. Cada regra do pacote traz o endereço da página
de onde veio e o dia em que foi conferida. As mensagens são em inglês.

```php
use ElePHPant\StructuredData\StructuredData;

$event = StructuredData::event()
    ->name('Night Run 2027')
    ->startDate('13/03/2027')
    ->image('/images/night-run.jpg');

$report = $event->validate();

echo $report->passes() ? 'passou' : 'não passou', "\n\n", implode("\n", $report->errors());
```

```text
não passou

[error] location: Missing required property "location". (event)
[error] location.address: Missing required property "location.address". (event)
[error] startDate: "startDate" is not an ISO 8601 date: "13/03/2027". (event)
[error] image: "image" is not an absolute URL: "/images/night-run.jpg".
```

## Os três níveis

| Nível | O que é | O que fazer |
|---|---|---|
| Erro (`error`) | Falta uma propriedade obrigatória ou um valor está errado. | Corrija. Assim a página não pode ter o resultado especial. |
| Aviso (`warning`) | Falta uma propriedade recomendada ou um nome não existe no schema.org. | Inclua se tiver a informação. |
| Observação (`notice`) | Algo para saber, como um formato que o Google não mostra mais. | Nada. |

`passes()` olha só os erros. `errors()`, `warnings()`, `notices()` e `issues()` devolvem listas de objetos `Issue`:

```php
$issue = $report->errors()[0];

echo $issue->code, "\n";    // para o seu programa, veja a lista de códigos
echo $issue->path, "\n";    // onde: "offers[1].price" é o preço da segunda oferta
echo $issue->message, "\n"; // para pessoas
echo $issue->source;        // a página do Google com a regra
```

```text
missing_required
location
Missing required property "location".
https://developers.google.com/search/docs/appearance/structured-data/event
```

[Códigos de problemas](./issue-codes) explica cada código e como resolver.

`validate()` nunca lança exceção por causa de dados ruins. Se você prefere uma exceção, nós, receitas e grafos têm `assertValid()`. A receita usa as regras do próprio perfil:

```php
use ElePHPant\StructuredData\Schema;
use ElePHPant\StructuredData\Validation\ValidationException;

try {
    Schema::product()->assertValid();
} catch (ValidationException $exception) {
    echo $exception->report->errors()[0];
}
```

```text
[error] name: Missing required property "name". (product-snippet)
```

## Quais regras são usadas

As regras de cada formato do Google são um perfil, como `product-snippet`. Uma receita sabe qual é o dela. Para outros
dados, o pacote escolhe pelo tipo de cada nó e fica com o perfil menos exigente quando vários servem. Você pode pedir
um:

```php
use ElePHPant\StructuredData\StructuredData;

$product = StructuredData::product()->name('Runner One')->offer(399.90, 'BRL');

echo count($product->validate()->errors()), ' erros como product snippet', "\n";
echo count($product->validate('merchant-listing')->errors()), ' erros como merchant listing';
```

```text
0 erros como product snippet
1 erros como merchant listing
```

As páginas das receitas dizem quais perfis elas usam.

::: warning Listas não são checadas como carrossel por conta própria
Muitas listas não querem ser um carrossel, e nada num `ItemList` mostra a diferença. `carousel()` e `courseList()` usam
as regras certas quando você chama `validate()` nelas. Para uma lista dentro de um `Graph`, ou lida de uma página, peça
o perfil: `validate('carousel')`, `validate('carousel-beta')` ou `validate('course-list')`.
:::

Um nó para o qual outro aponta, como quem publica um artigo, mostra os erros dele, mas não as recomendações. O Google
recomenda cerca de vinte propriedades para uma organização, e repetir isso em cada artigo esconderia os avisos que
importam. Valide a organização sozinha para vê-las.

## Dados de qualquer lugar

O validador lê JSON-LD que não foi escrito por este pacote:

```php
use ElePHPant\StructuredData\Validation\Validator;

$html = '<script type="application/ld+json">{"@context": "https://schema.org", "@type": "Movie", "name": "The Long Run"}</script>';

$report = (new Validator())->validateHtml($html);

echo implode("\n", $report->errors());
```

```text
[error] image: Missing required property "image". (movie)
```

Use `validateJson()` para um texto JSON e `validate()` para um array já decodificado. Para pegar os dados sem checar:

```php
use ElePHPant\StructuredData\Reader;

$documents = Reader::fromHtml($html);

echo $documents[0]['name'];
```

```text
The Long Run
```

Só JSON-LD é lido, não Microdata nem RDFa. Entradas com mais de 10 MB são recusadas, e há
[outros limites](./limitations#leitura-de-paginas) para dados que você não controla.

## Nos seus testes

O pacote tem uma asserção para PHPUnit, que também funciona no Pest:

```php
use ElePHPant\StructuredData\StructuredData;
use ElePHPant\StructuredData\Testing\StructuredDataAssertions;
use PHPUnit\Framework\TestCase;

final class ProductPageTest extends TestCase
{
    use StructuredDataAssertions;

    public function testStructuredData(): void
    {
        $html = '<html><head>' . StructuredData::website()->name('Example')->url('https://example.com/') . '</head></html>';

        self::assertValidStructuredData($html);
    }
}
```

<!-- php
(new ProductPageTest('testStructuredData'))->testStructuredData();
-->

Ela recebe HTML, um texto JSON, um nó, um grafo ou uma receita, checada com o próprio perfil. Uma página sem nenhum
JSON-LD falha. No Laravel, passe o conteúdo de
uma resposta: `self::assertValidStructuredData($this->get('/shoes/runner-one')->getContent())`.

As [meta tags](./meta-tags#nos-seus-testes) têm asserções próprias: `assertValidMeta()`, `assertMetaTag()` e
`assertNoMetaTag()`.

## O que nenhum validador consegue dizer

Que os dados combinam com o que a página mostra, que as avaliações são reais ou que o Google vai exibir o resultado.
Seguir as [diretrizes](./what-is-structured-data#regras-para-seguir) é com você. Depois de publicar, use o
[Teste de pesquisa aprimorada](https://search.google.com/test/rich-results) e os relatórios do Search Console.
