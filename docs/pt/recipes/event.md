---
description: "Algo com data e lugar: um show, uma corrida, um curso presencial."
---

# Evento

Algo com data e lugar: um show, uma corrida, um curso presencial.

## Exemplo

<<< ../../../examples/recipes/event.php

## O JSON que sai

<<< ../../parts/json/event.json

## O que o Google faz com isso

O Google pode mostrar na lista de eventos, com data, local e ingressos, em alguns países, entre eles o Brasil. Ele não
mostra eventos que acontecem só pela internet.

## Bom saber

- Cada evento tem a própria página. Uma banda em turnê tem um evento para cada cidade.
- Não apague um evento cancelado. Chame `eventStatus('EventCancelled')` e mantenha a data.
- Quando a data muda, use `eventStatus('EventRescheduled')`, a data nova em `startDate()` e a antiga em
  `previousStartDate()`.
- Se não souber o horário, informe só o dia: `2027-03-13`. Meia-noite estaria errado.

## Propriedades

O `validate()` checa estas. "Obrigatória" é o que o Google precisa para o recurso. "Recomendada" pode ficar de fora. As
regras de uma propriedade dentro de outra, como `offers.price`, só valem quando a de fora existe.

<!--@include: ../../parts/pt/rules/event.md-->

## Métodos

Os métodos de `StructuredData::event()`. Valores vazios ficam de fora, e [Como as receitas funcionam](../guide/recipes)
explica o resto. Para qualquer outra propriedade do schema.org, use `with()`.

<!--@include: ../../parts/pt/methods/event.md-->

## Páginas oficiais

- [Documentação do Google](https://developers.google.com/search/docs/appearance/structured-data/event)
- [`Event` no schema.org](https://schema.org/Event)
