---
description: "Um curso, na página dele."
---

# Curso

Um curso, na página dele.

## Exemplo

<<< ../../../examples/recipes/course.php

## O JSON que sai

<<< ../../parts/json/course.json

## O que o Google faz com isso

O Google só mostra cursos em lista. Esta página precisa de uma [lista de cursos](./course-list) que aponte para ela.

## Bom saber

- O provedor é quem ensina ou publica o curso, não o site que vende.
- Uma palestra ou aula avulsa não é curso para o Google. Um curso tem uma sequência de aulas sobre um assunto.

## Propriedades

O `validate()` checa estas. "Obrigatória" é o que o Google precisa para o recurso. "Recomendada" pode ficar de fora. As
regras de uma propriedade dentro de outra, como `offers.price`, só valem quando a de fora existe.

<!--@include: ../../parts/pt/rules/course.md-->

## Métodos

Os métodos de `StructuredData::course()`. Valores vazios ficam de fora, e [Como as receitas funcionam](../guide/recipes)
explica o resto. Para qualquer outra propriedade do schema.org, use `with()`.

<!--@include: ../../parts/pt/methods/course.md-->

## Páginas oficiais

- [Documentação do Google](https://developers.google.com/search/docs/appearance/structured-data/course)
- [`Course` no schema.org](https://schema.org/Course)
