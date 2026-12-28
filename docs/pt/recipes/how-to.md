---
description: "Instruções para fazer alguma coisa, passo a passo."
---

# Passo a passo

Instruções para fazer alguma coisa, passo a passo.

## Exemplo

<<< ../../../examples/recipes/how-to.php

## O JSON que sai

<<< ../../parts/json/how-to.json

## O que o Google faz com isso

**O Google não mostra mais resultados de passo a passo.** Ele removeu do celular em agosto de 2023 e do computador em
13 de setembro de 2023. A marcação continua válida no schema.org, e outros programas podem ler.

## Bom saber

- Para cozinha, use [Receita culinária](./recipe), que o Google mostra.
- Se houver um vídeo do passo a passo, a receita de [vídeo](./video) vale mais.

## Propriedades

O `validate()` checa estas. "Obrigatória" é o que o Google precisa para o recurso. "Recomendada" pode ficar de fora. As
regras de uma propriedade dentro de outra, como `offers.price`, só valem quando a de fora existe.

<!--@include: ../../parts/pt/rules/how-to.md-->

## Métodos

Os métodos de `StructuredData::howTo()`. Valores vazios ficam de fora, e [Como as receitas funcionam](../guide/recipes)
explica o resto. Para qualquer outra propriedade do schema.org, use `with()`.

<!--@include: ../../parts/pt/methods/how-to.md-->

## Páginas oficiais

- [Aviso de remoção do Google](https://developers.google.com/search/blog/2023/08/howto-faq-changes)
- [`HowTo` no schema.org](https://schema.org/HowTo)
