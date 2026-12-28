---
description: "O caminho da página inicial até a página atual, como em 'Início > Tênis > Corrida'. Quase toda página pode ter."
---

# Trilha de navegação

O caminho da página inicial até a página atual, como em "Início > Tênis > Corrida". Quase toda página pode ter.

## Exemplo

<<< ../../../examples/recipes/breadcrumb.php

## O JSON que sai

<<< ../../parts/json/breadcrumb.json

## O que o Google faz com isso

O Google pode mostrar o caminho no resultado, no lugar do endereço da página.

## Bom saber

- A página atual vem por último, com `null` no lugar do endereço.
- A maioria das receitas tem o método `breadcrumb()`, que recebe o mesmo array, então não é preciso usar duas receitas
  na página.
- O Google pede pelo menos dois itens. A página inicial não precisa de trilha.

## Propriedades

O `validate()` checa estas. "Obrigatória" é o que o Google precisa para o recurso. "Recomendada" pode ficar de fora. As
regras de uma propriedade dentro de outra, como `offers.price`, só valem quando a de fora existe.

<!--@include: ../../parts/pt/rules/breadcrumb.md-->

## Métodos

Os métodos de `StructuredData::breadcrumb()`. Valores vazios ficam de fora, e [Como as receitas funcionam](../guide/recipes)
explica o resto. Para qualquer outra propriedade do schema.org, use `with()`.

<!--@include: ../../parts/pt/methods/breadcrumb.md-->

## Páginas oficiais

- [Documentação do Google](https://developers.google.com/search/docs/appearance/structured-data/breadcrumb)
- [`BreadcrumbList` no schema.org](https://schema.org/BreadcrumbList)
