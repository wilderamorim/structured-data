---
description: "A nota média que as pessoas deram a uma empresa como lugar para trabalhar."
---

# Avaliação de empregador

A nota média que as pessoas deram a uma empresa como lugar para trabalhar.

## Exemplo

<<< ../../../examples/recipes/employer-rating.php

## O JSON que sai

<<< ../../parts/json/employer-rating.json

## O que o Google faz com isso

A nota pode aparecer ao lado das vagas daquela empresa na busca de empregos do Google.

## Bom saber

- É para sites em que usuários avaliam empregadores. A média e a quantidade precisam vir das notas que os usuários
  deram.
- A página também precisa mostrar as notas.

## Propriedades

O `validate()` checa estas. "Obrigatória" é o que o Google precisa para o recurso. "Recomendada" pode ficar de fora. As
regras de uma propriedade dentro de outra, como `offers.price`, só valem quando a de fora existe.

<!--@include: ../../parts/pt/rules/employer-rating.md-->

## Métodos

Os métodos de `StructuredData::employerRating()`. Valores vazios ficam de fora, e [Como as receitas funcionam](../guide/recipes)
explica o resto. Para qualquer outra propriedade do schema.org, use `with()`.

<!--@include: ../../parts/pt/methods/employer-rating.md-->

## Páginas oficiais

- [Documentação do Google](https://developers.google.com/search/docs/appearance/structured-data/employer-rating)
- [`EmployerAggregateRating` no schema.org](https://schema.org/EmployerAggregateRating)
