---
description: "Como a loja envia: quanto custa, quanto tempo leva e onde entrega."
---

# Política de frete

Como a loja envia: quanto custa, quanto tempo leva e onde entrega.

## Exemplo

<<< ../../../examples/recipes/shipping-policy.php

## O JSON que sai

<<< ../../parts/json/shipping-policy.json

## O que o Google faz com isso

O Google pode mostrar o custo e o prazo ao lado dos produtos da loja. O que estiver no Merchant Center ou no Search
Console vale mais que a marcação.

## Bom saber

- Chame `condition()` uma vez para cada caso: um para cada região ou faixa de valor do pedido.
- `rate: 0` significa frete grátis. Sem `rate`, o custo fica faltando.
- Quando um produto é enviado de outro jeito, use o argumento `shipping` de `offer()` naquele [produto](./product).

## Propriedades

O `validate()` checa estas. "Obrigatória" é o que o Google precisa para o recurso. "Recomendada" pode ficar de fora. As
regras de uma propriedade dentro de outra, como `offers.price`, só valem quando a de fora existe.

<!--@include: ../../parts/pt/rules/shipping-policy.md-->

## Métodos

Os métodos de `StructuredData::shippingPolicy()`. Valores vazios ficam de fora, e [Como as receitas funcionam](../guide/recipes)
explica o resto. Para qualquer outra propriedade do schema.org, use `with()`.

<!--@include: ../../parts/pt/methods/shipping-policy.md-->

## Páginas oficiais

- [Documentação do Google](https://developers.google.com/search/docs/appearance/structured-data/shipping-policy)
- [`ShippingService` no schema.org](https://schema.org/ShippingService)
