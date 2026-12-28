---
description: "Uma receita de cozinha, de um prato ou de uma bebida. No código ela se chama `CookingRecipe`, porque todo construtor deste pacote é chamado de receita."
---

# Receita culinária

Uma receita de cozinha, de um prato ou de uma bebida. No código ela se chama `CookingRecipe`, porque todo construtor
deste pacote é chamado de receita.

## Exemplo

<<< ../../../examples/recipes/recipe.php

## O JSON que sai

<<< ../../parts/json/recipe.json

## O que o Google faz com isso

O Google pode mostrar a foto, o tempo, a nota e os ingredientes. Só o nome e uma imagem são obrigatórios.

## Bom saber

- Os tempos são em minutos. `prepTime()` e `cookTime()` andam juntos, ou use `totalTime()`.
- Não numere os passos no texto. A ordem das chamadas é a ordem da receita.
- Quando a receita tem partes, como massa e recheio, use `section()`.
- `calories()` é por porção, por isso precisa de `yield()`.
- Um creme para o rosto ou uma tinta não é receita para o Google. Precisa ser comida.

## Propriedades

O `validate()` checa estas. "Obrigatória" é o que o Google precisa para o recurso. "Recomendada" pode ficar de fora. As
regras de uma propriedade dentro de outra, como `offers.price`, só valem quando a de fora existe.

<!--@include: ../../parts/pt/rules/recipe.md-->

## Métodos

Os métodos de `StructuredData::recipe()`. Valores vazios ficam de fora, e [Como as receitas funcionam](../guide/recipes)
explica o resto. Para qualquer outra propriedade do schema.org, use `with()`.

<!--@include: ../../parts/pt/methods/recipe.md-->

## Páginas oficiais

- [Documentação do Google](https://developers.google.com/search/docs/appearance/structured-data/recipe)
- [`Recipe` no schema.org](https://schema.org/Recipe)
