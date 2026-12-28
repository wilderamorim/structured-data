---
description: "Um lugar que serve comida. É um negócio local com cardápio, tipo de culinária e reservas."
---

# Restaurante

Um lugar que serve comida. É um [negócio local](./local-business) com cardápio, tipo de culinária e reservas.

## Exemplo

<<< ../../../examples/recipes/restaurant.php

## O JSON que sai

<<< ../../parts/json/restaurant.json

## O que o Google faz com isso

O mesmo que para negócio local. Existe também um carrossel de restaurantes, que o Google limita a alguns provedores.

## Bom saber

- Para bar ou café, use `type('BarOrPub')` ou `type('CafeOrCoffeeShop')`.
- Horário que passa da meia-noite fica numa chamada só: das `18:00` à `01:00`.
- Para feriados e férias, use `closedOn()` com o primeiro e o último dia.

## Propriedades

O `validate()` checa estas. "Obrigatória" é o que o Google precisa para o recurso. "Recomendada" pode ficar de fora. As
regras de uma propriedade dentro de outra, como `offers.price`, só valem quando a de fora existe.

### O restaurante

<!--@include: ../../parts/pt/rules/food-establishment.md-->

### Num carrossel de restaurantes

<!--@include: ../../parts/pt/rules/restaurant-carousel.md-->

## Métodos

Os métodos de `StructuredData::restaurant()`. Valores vazios ficam de fora, e [Como as receitas funcionam](../guide/recipes)
explica o resto. Para qualquer outra propriedade do schema.org, use `with()`.

<!--@include: ../../parts/pt/methods/restaurant.md-->

## Páginas oficiais

- [Documentação do Google](https://developers.google.com/search/docs/appearance/structured-data/local-business)
- [`Restaurant` no schema.org](https://schema.org/Restaurant)
