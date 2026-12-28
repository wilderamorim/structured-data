---
description: "Uma página sobre uma pessoa ou organização que participa do site: a página de um autor, de um membro do fórum ou de um funcionário."
---

# Página de perfil

Uma página sobre uma pessoa ou organização que participa do site: a página de um autor, de um membro do fórum ou de um
funcionário.

## Exemplo

<<< ../../../examples/recipes/profile-page.php

## O JSON que sai

<<< ../../parts/json/profile-page.json

## O que o Google faz com isso

Ajuda o Google a entender quem cria o conteúdo, para os resultados sobre discussões e pessoas.

## Bom saber

- A página inicial de uma loja e uma página que lista muitas pessoas não são páginas de perfil.
- `interactionStatistic()` é o que os outros fizeram, como seguir. `agentInteractionStatistic()` é o que a pessoa fez,
  como escrever posts.

## Propriedades

O `validate()` checa estas. "Obrigatória" é o que o Google precisa para o recurso. "Recomendada" pode ficar de fora. As
regras de uma propriedade dentro de outra, como `offers.price`, só valem quando a de fora existe.

<!--@include: ../../parts/pt/rules/profile-page.md-->

## Métodos

Os métodos de `StructuredData::profilePage()`. Valores vazios ficam de fora, e [Como as receitas funcionam](../guide/recipes)
explica o resto. Para qualquer outra propriedade do schema.org, use `with()`.

<!--@include: ../../parts/pt/methods/profile-page.md-->

## Páginas oficiais

- [Documentação do Google](https://developers.google.com/search/docs/appearance/structured-data/profile-page)
- [`ProfilePage` no schema.org](https://schema.org/ProfilePage)
