---
description: "Um negócio que as pessoas visitam ou chamam, com endereço e horário: uma loja, uma clínica, um salão."
---

# Negócio local

Um negócio que as pessoas visitam ou chamam, com endereço e horário: uma loja, uma clínica, um salão.

## Exemplo

<<< ../../../examples/recipes/local-business.php

## O JSON que sai

<<< ../../parts/json/local-business.json

## O que o Google faz com isso

O Google pode usar o horário, o telefone e o endereço no painel do negócio. O Perfil da Empresa no Google continua
sendo o que mais importa no Maps, e isto não o substitui.

## Bom saber

- Informe o tipo mais exato do schema.org: `type('Dentist')`, `type('HairSalon')`, `type('AutoRepair')`.
- Chame `openingHours()` uma vez para cada grupo de dias com o mesmo horário. Diga `closedOn('Sunday')` para os dias
  em que fecha.
- Empresa com várias unidades tem uma página e um bloco para cada unidade.
- Avaliações do seu negócio no seu próprio site não geram estrelas.

## Propriedades

O `validate()` checa estas. "Obrigatória" é o que o Google precisa para o recurso. "Recomendada" pode ficar de fora. As
regras de uma propriedade dentro de outra, como `offers.price`, só valem quando a de fora existe.

<!--@include: ../../parts/pt/rules/local-business.md-->

## Métodos

Os métodos de `StructuredData::localBusiness()`. Valores vazios ficam de fora, e [Como as receitas funcionam](../guide/recipes)
explica o resto. Para qualquer outra propriedade do schema.org, use `with()`.

<!--@include: ../../parts/pt/methods/local-business.md-->

## Páginas oficiais

- [Documentação do Google](https://developers.google.com/search/docs/appearance/structured-data/local-business)
- [`LocalBusiness` no schema.org](https://schema.org/LocalBusiness)
