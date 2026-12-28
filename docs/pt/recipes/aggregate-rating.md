---
description: "A média de muitas notas dadas a uma coisa, como 4,4 estrelas de 132 pessoas."
---

# Média de avaliações

A média de muitas notas dadas a uma coisa, como 4,4 estrelas de 132 pessoas.

## Exemplo

<<< ../../../examples/recipes/aggregate-rating.php

## O JSON que sai

<<< ../../parts/json/aggregate-rating.json

## O que o Google faz com isso

O Google pode mostrar as estrelas e a quantidade, para os mesmos tipos de item de uma [avaliação](./review).

## Bom saber

- As notas precisam ser de usuários e estar visíveis na página. Não copie notas de outros sites.
- Dentro de um produto ou aplicativo, use `aggregateRating()` daquela receita.
- A escala vai de 1 a 5, a menos que você diga outra com `worstRating()` e `bestRating()`.

## Propriedades

O `validate()` checa estas. "Obrigatória" é o que o Google precisa para o recurso. "Recomendada" pode ficar de fora. As
regras de uma propriedade dentro de outra, como `offers.price`, só valem quando a de fora existe.

<!--@include: ../../parts/pt/rules/aggregate-rating.md-->

## Métodos

Os métodos de `StructuredData::aggregateRating()`. Valores vazios ficam de fora, e [Como as receitas funcionam](../guide/recipes)
explica o resto. Para qualquer outra propriedade do schema.org, use `with()`.

<!--@include: ../../parts/pt/methods/aggregate-rating.md-->

## Páginas oficiais

- [Documentação do Google](https://developers.google.com/search/docs/appearance/structured-data/review-snippet)
- [`AggregateRating` no schema.org](https://schema.org/AggregateRating)
