---
description: "Uma casa, um apartamento ou um quarto alugado por temporada."
---

# Aluguel por temporada

Uma casa, um apartamento ou um quarto alugado por temporada.

## Exemplo

<<< ../../../examples/recipes/vacation-rental.php

## O JSON que sai

<<< ../../parts/json/vacation-rental.json

## O que o Google faz com isso

O Google só mostra os de sites conectados ao **Hotel Center** e aceitos nele. Sem essa conexão, a marcação não faz
nada nos resultados.

## Bom saber

- Precisa de pelo menos 8 fotos, com uma de quarto, uma de banheiro e uma de área comum.
- Informe as coordenadas com 5 casas decimais, como texto se as últimas forem zero.
- Os nomes das comodidades vêm de uma lista fechada do Google, como `wifi`, `pool` e `petsAllowed`. A tabela abaixo
  traz todos.

## Propriedades

O `validate()` checa estas. "Obrigatória" é o que o Google precisa para o recurso. "Recomendada" pode ficar de fora. As
regras de uma propriedade dentro de outra, como `offers.price`, só valem quando a de fora existe.

<!--@include: ../../parts/pt/rules/vacation-rental.md-->

## Métodos

Os métodos de `StructuredData::vacationRental()`. Valores vazios ficam de fora, e [Como as receitas funcionam](../guide/recipes)
explica o resto. Para qualquer outra propriedade do schema.org, use `with()`.

<!--@include: ../../parts/pt/methods/vacation-rental.md-->

## Páginas oficiais

- [Documentação do Google](https://developers.google.com/search/docs/appearance/structured-data/vacation-rental)
- [`VacationRental` no schema.org](https://schema.org/VacationRental)
