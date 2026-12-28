---
description: "O programa da loja para membros, com os níveis e o que cada um oferece."
---

# Programa de fidelidade

O programa da loja para membros, com os níveis e o que cada um oferece.

## Exemplo

<<< ../../../examples/recipes/loyalty-program.php

## O JSON que sai

<<< ../../parts/json/loyalty-program.json

## O que o Google faz com isso

O Google pode mostrar preços para membros e pontos ao lado dos produtos. O recurso existe na Alemanha, na Austrália,
no Brasil, no Canadá, nos Estados Unidos, na França, no México e no Reino Unido.

## Bom saber

- O Google lê dois benefícios: pontos (`TierBenefitLoyaltyPoints`) e preços menores (`TierBenefitLoyaltyPrice`).
- Dê um `id` ao nível quando um produto precisar apontar para ele. O preço para membros vai no argumento
  `priceSpecification` de `offer()`, montado com `Commerce::priceSpecification()`.

## Propriedades

O `validate()` checa estas. "Obrigatória" é o que o Google precisa para o recurso. "Recomendada" pode ficar de fora. As
regras de uma propriedade dentro de outra, como `offers.price`, só valem quando a de fora existe.

<!--@include: ../../parts/pt/rules/loyalty-program.md-->

## Métodos

Os métodos de `StructuredData::loyaltyProgram()`. Valores vazios ficam de fora, e [Como as receitas funcionam](../guide/recipes)
explica o resto. Para qualquer outra propriedade do schema.org, use `with()`.

<!--@include: ../../parts/pt/methods/loyalty-program.md-->

## Páginas oficiais

- [Documentação do Google](https://developers.google.com/search/docs/appearance/structured-data/loyalty-program)
- [`MemberProgram` no schema.org](https://schema.org/MemberProgram)
