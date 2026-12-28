---
description: "Uma notícia. É um artigo com um tipo mais exato e um método para paywall."
---

# Notícia

Uma notícia. É um [artigo](./article) com um tipo mais exato e um método para paywall.

## Exemplo

<<< ../../../examples/recipes/news-article.php

## O JSON que sai

<<< ../../parts/json/news-article.json

## O que o Google faz com isso

O mesmo que para artigo. Em conteúdo pago, a marcação diz ao Google que o texto escondido é para assinantes e não uma
tentativa de enganá-lo, o que é contra as políticas de spam.

## Bom saber

- `paywalled()` recebe a classe do elemento que só assinantes veem. O Google aceita apenas seletores de classe, como
  `.paywall`, e não `#id`.
- Se a notícia é aberta, não chame `paywalled()`.

## Propriedades

O `validate()` checa estas. "Obrigatória" é o que o Google precisa para o recurso. "Recomendada" pode ficar de fora. As
regras de uma propriedade dentro de outra, como `offers.price`, só valem quando a de fora existe.

### O artigo

<!--@include: ../../parts/pt/rules/article.md-->

### O paywall

<!--@include: ../../parts/pt/rules/paywalled-content.md-->

## Métodos

Os métodos de `StructuredData::newsArticle()`. Valores vazios ficam de fora, e [Como as receitas funcionam](../guide/recipes)
explica o resto. Para qualquer outra propriedade do schema.org, use `with()`.

<!--@include: ../../parts/pt/methods/news-article.md-->

## Páginas oficiais

- [Documentação do Google: article](https://developers.google.com/search/docs/appearance/structured-data/article)
- [Documentação do Google: paywalled-content](https://developers.google.com/search/docs/appearance/structured-data/paywalled-content)
- [`NewsArticle` no schema.org](https://schema.org/NewsArticle)
