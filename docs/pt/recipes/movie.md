---
description: "Um filme. O Google lê como item de uma lista, como 'os melhores filmes do ano'."
---

# Filme

Um filme. O Google lê como item de uma lista, como "os melhores filmes do ano".

## Exemplo

<<< ../../../examples/recipes/movie.php

## O JSON que sai

<<< ../../parts/json/movie.json

## O que o Google faz com isso

O Google só mostra filmes em carrossel, e só no celular. Passe os filmes para um [carrossel](./carousel).

## Bom saber

- A imagem é um cartaz, na proporção 6:9.
- `dateCreated()` é a data de lançamento.

## Propriedades

O `validate()` checa estas. "Obrigatória" é o que o Google precisa para o recurso. "Recomendada" pode ficar de fora. As
regras de uma propriedade dentro de outra, como `offers.price`, só valem quando a de fora existe.

<!--@include: ../../parts/pt/rules/movie.md-->

## Métodos

Os métodos de `StructuredData::movie()`. Valores vazios ficam de fora, e [Como as receitas funcionam](../guide/recipes)
explica o resto. Para qualquer outra propriedade do schema.org, use `with()`.

<!--@include: ../../parts/pt/methods/movie.md-->

## Páginas oficiais

- [Documentação do Google](https://developers.google.com/search/docs/appearance/structured-data/movie)
- [`Movie` no schema.org](https://schema.org/Movie)
