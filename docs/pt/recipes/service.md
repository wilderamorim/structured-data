---
description: "Algo que uma empresa faz para os clientes: um conserto, uma consulta, um plano de limpeza."
---

# Serviço

Algo que uma empresa faz para os clientes: um conserto, uma consulta, um plano de limpeza.

## Exemplo

<<< ../../../examples/recipes/service.php

## O JSON que sai

<<< ../../parts/json/service.json

## O que o Google faz com isso

**O Google não tem resultado especial para serviços.** A marcação descreve a página de um jeito que programas
entendem, e não muda nada nos resultados por si só.

## Bom saber

- Se os clientes vão até você, [Negócio local](./local-business) importa mais. O prestador do serviço pode ser esse
  negócio.
- Não use [Produto](./product) para um serviço só para conseguir estrelas. O Google pede que a marcação seja o que a
  página é.

## Propriedades

O `validate()` checa estas. "Obrigatória" é o que o Google precisa para o recurso. "Recomendada" pode ficar de fora. As
regras de uma propriedade dentro de outra, como `offers.price`, só valem quando a de fora existe.

<!--@include: ../../parts/pt/rules/service.md-->

## Métodos

Os métodos de `StructuredData::service()`. Valores vazios ficam de fora, e [Como as receitas funcionam](../guide/recipes)
explica o resto. Para qualquer outra propriedade do schema.org, use `with()`.

<!--@include: ../../parts/pt/methods/service.md-->

## Páginas oficiais

- [Documentação do Google](https://developers.google.com/search/docs/appearance/structured-data/search-gallery)
- [`Service` no schema.org](https://schema.org/Service)
