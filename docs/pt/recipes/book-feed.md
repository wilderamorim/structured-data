---
description: "Um arquivo que diz ao Google onde cada livro pode ser comprado ou emprestado. É para livrarias e sistemas de bibliotecas."
---

# Feed de livros

Um arquivo que diz ao Google onde cada livro pode ser comprado ou emprestado. É para livrarias e sistemas de
bibliotecas.

## Exemplo

<<< ../../../examples/recipes/book-feed.php

## O JSON que sai

<<< ../../parts/json/book-feed.json

## O que o Google faz com isso

**Acesso restrito.** O Google só recebe o feed de provedores que aceitou. Para uma livraria comum, use
[Produto](./product).

## Bom saber

- Não é marcação de página. Grave num arquivo com `toJson()`. `toScript()` lança uma exceção.
- Um livro é uma obra, e cada versão impressa ou digital é uma edição com ISBN próprio.
- Um feed tem livros ou bibliotecas, não os dois.

## Propriedades

O `validate()` checa estas. "Obrigatória" é o que o Google precisa para o recurso. "Recomendada" pode ficar de fora. As
regras de uma propriedade dentro de outra, como `offers.price`, só valem quando a de fora existe.

<!--@include: ../../parts/pt/rules/book-feed.md-->

## Métodos

Os métodos de `StructuredData::bookFeed()`. Valores vazios ficam de fora, e [Como as receitas funcionam](../guide/recipes)
explica o resto. Para qualquer outra propriedade do schema.org, use `with()`.

<!--@include: ../../parts/pt/methods/book-feed.md-->

## Páginas oficiais

- [Documentação do Google](https://developers.google.com/search/docs/appearance/structured-data/book)
- [`DataFeed` no schema.org](https://schema.org/DataFeed)
