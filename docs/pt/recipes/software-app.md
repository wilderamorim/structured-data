---
description: "Um aplicativo de celular, de computador ou de navegador."
---

# Aplicativo

Um aplicativo de celular, de computador ou de navegador.

## Exemplo

<<< ../../../examples/recipes/software-app.php

## O JSON que sai

<<< ../../parts/json/software-app.json

## O que o Google faz com isso

O Google pode mostrar a nota, o preço e a categoria. Ele precisa de um preço e de uma média ou avaliação.

## Bom saber

- Aplicativo gratuito tem preço `0`: `offer(0)`.
- O Google não mostra nada para um jogo só com o tipo `VideoGame`. Informe dois tipos: `type('VideoGame',
  'MobileApplication')`.

## Propriedades

O `validate()` checa estas. "Obrigatória" é o que o Google precisa para o recurso. "Recomendada" pode ficar de fora. As
regras de uma propriedade dentro de outra, como `offers.price`, só valem quando a de fora existe.

<!--@include: ../../parts/pt/rules/software-app.md-->

## Métodos

Os métodos de `StructuredData::softwareApp()`. Valores vazios ficam de fora, e [Como as receitas funcionam](../guide/recipes)
explica o resto. Para qualquer outra propriedade do schema.org, use `with()`.

<!--@include: ../../parts/pt/methods/software-app.md-->

## Páginas oficiais

- [Documentação do Google](https://developers.google.com/search/docs/appearance/structured-data/software-app)
- [`SoftwareApplication` no schema.org](https://schema.org/SoftwareApplication)
