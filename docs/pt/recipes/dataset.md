---
description: "Dados que as pessoas podem baixar ou consultar: uma tabela, uma coleção de medições, estatísticas."
---

# Conjunto de dados

Dados que as pessoas podem baixar ou consultar: uma tabela, uma coleção de medições, estatísticas.

## Exemplo

<<< ../../../examples/recipes/dataset.php

## O JSON que sai

<<< ../../parts/json/dataset.json

## O que o Google faz com isso

Aparece no [Dataset Search](https://datasetsearch.research.google.com/), uma busca separada para pesquisadores. Não
aparece nos resultados comuns.

## Bom saber

- A descrição precisa ter de 50 a 5000 caracteres.
- Chame `distribution()` uma vez para cada arquivo.
- Um intervalo de tempo é escrito como `2015-01-01/2025-12-31`. Com `..` no fim, os dados ainda estão sendo coletados.

## Propriedades

O `validate()` checa estas. "Obrigatória" é o que o Google precisa para o recurso. "Recomendada" pode ficar de fora. As
regras de uma propriedade dentro de outra, como `offers.price`, só valem quando a de fora existe.

<!--@include: ../../parts/pt/rules/dataset.md-->

## Métodos

Os métodos de `StructuredData::dataset()`. Valores vazios ficam de fora, e [Como as receitas funcionam](../guide/recipes)
explica o resto. Para qualquer outra propriedade do schema.org, use `with()`.

<!--@include: ../../parts/pt/methods/dataset.md-->

## Páginas oficiais

- [Documentação do Google](https://developers.google.com/search/docs/appearance/structured-data/dataset)
- [`Dataset` no schema.org](https://schema.org/Dataset)
