---
description: "A página de uma escola que lista os cursos."
---

# Lista de cursos

A página de uma escola que lista os cursos.

## Exemplo

<<< ../../../examples/recipes/course-list.php

## O JSON que sai

<<< ../../parts/json/course-list.json

## O que o Google faz com isso

O Google pode mostrar os cursos com nome e provedor num só resultado. O recurso só existe em inglês.

## Bom saber

- Precisa de pelo menos três cursos.
- Quando cada curso tem página própria, informe os endereços com `items()` e coloque um [curso](./course) em cada
  página.

## Propriedades

O `validate()` checa estas. "Obrigatória" é o que o Google precisa para o recurso. "Recomendada" pode ficar de fora. As
regras de uma propriedade dentro de outra, como `offers.price`, só valem quando a de fora existe.

<!--@include: ../../parts/pt/rules/course-list.md-->

## Métodos

Os métodos de `StructuredData::courseList()`. Valores vazios ficam de fora, e [Como as receitas funcionam](../guide/recipes)
explica o resto. Para qualquer outra propriedade do schema.org, use `with()`.

<!--@include: ../../parts/pt/methods/course-list.md-->

## Páginas oficiais

- [Documentação do Google](https://developers.google.com/search/docs/appearance/structured-data/course)
- [`ItemList` no schema.org](https://schema.org/ItemList)
