---
description: "Uma avaliação de alguma coisa: um restaurante, um livro, um filme. A página é sobre a própria avaliação."
---

# Avaliação

Uma avaliação de alguma coisa: um restaurante, um livro, um filme. A página é sobre a própria avaliação.

## Exemplo

<<< ../../../examples/recipes/review.php

## O JSON que sai

<<< ../../parts/json/review.json

## O que o Google faz com isso

O Google pode mostrar estrelas e um trecho. Isso vale só para alguns tipos de item, como livros, cursos, eventos,
negócios locais, filmes, produtos, receitas e aplicativos.

## Bom saber

- Um negócio não ganha estrelas com avaliações dele mesmo no próprio site. O Google ignora essas avaliações para
  negócios locais e organizações.
- Para avaliar um produto ou aplicativo que já tem marcação, use `review()` daquela receita.
- O nome do autor é de uma pessoa ou organização, não "50% de desconto até sábado". Precisa ter menos de 100
  caracteres.

## Propriedades

O `validate()` checa estas. "Obrigatória" é o que o Google precisa para o recurso. "Recomendada" pode ficar de fora. As
regras de uma propriedade dentro de outra, como `offers.price`, só valem quando a de fora existe.

<!--@include: ../../parts/pt/rules/review.md-->

## Métodos

Os métodos de `StructuredData::review()`. Valores vazios ficam de fora, e [Como as receitas funcionam](../guide/recipes)
explica o resto. Para qualquer outra propriedade do schema.org, use `with()`.

<!--@include: ../../parts/pt/methods/review.md-->

## Páginas oficiais

- [Documentação do Google](https://developers.google.com/search/docs/appearance/structured-data/review-snippet)
- [`Review` no schema.org](https://schema.org/Review)
