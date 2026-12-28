---
description: "Uma ferramenta do seu site que resolve equações e mostra os passos."
---

# Resolvedor de matemática

Uma ferramenta do seu site que resolve equações e mostra os passos.

## Exemplo

<<< ../../../examples/recipes/math-solver.php

## O JSON que sai

<<< ../../parts/json/math-solver.json

## O que o Google faz com isso

O Google pode oferecer a sua ferramenta a quem busca uma equação, e enviar a expressão para ela.

## Bom saber

- Vai na página inicial da ferramenta.
- O endereço em `solve()` tem `{math_expression_string}` no lugar da expressão.
- Os tipos de problema vêm de uma lista na página do Google.

## Propriedades

O `validate()` checa estas. "Obrigatória" é o que o Google precisa para o recurso. "Recomendada" pode ficar de fora. As
regras de uma propriedade dentro de outra, como `offers.price`, só valem quando a de fora existe.

<!--@include: ../../parts/pt/rules/math-solver.md-->

## Métodos

Os métodos de `StructuredData::mathSolver()`. Valores vazios ficam de fora, e [Como as receitas funcionam](../guide/recipes)
explica o resto. Para qualquer outra propriedade do schema.org, use `with()`.

<!--@include: ../../parts/pt/methods/math-solver.md-->

## Páginas oficiais

- [Documentação do Google](https://developers.google.com/search/docs/appearance/structured-data/math-solvers)
- [`MathSolver` no schema.org](https://schema.org/MathSolver)
