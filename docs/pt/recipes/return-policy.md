---
description: "As regras da loja para devolução: quantos dias, por qual meio e quem paga."
---

# Política de devolução

As regras da loja para devolução: quantos dias, por qual meio e quem paga.

## Exemplo

<<< ../../../examples/recipes/return-policy.php

## O JSON que sai

<<< ../../parts/json/return-policy.json

## O que o Google faz com isso

O Google pode mostrar a política ao lado dos produtos da loja e no painel de conhecimento. Se você também configurar
no Merchant Center ou no Search Console, vale a configuração de lá.

## Bom saber

- Informe na [organização](./organization), uma vez. Não é preciso repetir em cada produto.
- Quando um produto tem outras regras, use o argumento `returns` de `offer()` naquele [produto](./product).
- Se preferir não descrever, basta `merchantReturnLink()` com o endereço da página da sua política.

## Propriedades

O `validate()` checa estas. "Obrigatória" é o que o Google precisa para o recurso. "Recomendada" pode ficar de fora. As
regras de uma propriedade dentro de outra, como `offers.price`, só valem quando a de fora existe.

<!--@include: ../../parts/pt/rules/merchant-return-policy.md-->

## Métodos

Os métodos de `StructuredData::merchantReturnPolicy()`. Valores vazios ficam de fora, e [Como as receitas funcionam](../guide/recipes)
explica o resto. Para qualquer outra propriedade do schema.org, use `with()`.

<!--@include: ../../parts/pt/methods/return-policy.md-->

## Páginas oficiais

- [Documentação do Google](https://developers.google.com/search/docs/appearance/structured-data/return-policy)
- [`MerchantReturnPolicy` no schema.org](https://schema.org/MerchantReturnPolicy)
