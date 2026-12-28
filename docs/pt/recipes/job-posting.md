---
description: "Uma vaga de emprego, na página dela, em que dá para se candidatar."
---

# Vaga de emprego

Uma vaga de emprego, na página dela, em que dá para se candidatar.

## Exemplo

<<< ../../../examples/recipes/job-posting.php

## O JSON que sai

<<< ../../parts/json/job-posting.json

## O que o Google faz com isso

A vaga pode aparecer na busca de empregos do Google, nos países em que ela existe.

## Bom saber

- Quando a vaga for preenchida, tire a página do ar ou coloque uma data passada em `validThrough()`. Manter vaga
  vencida é contra as políticas do Google.
- O título é só o cargo: "Pessoa desenvolvedora PHP", sem salário, cidade ou empresa.
- Para vaga sempre remota, chame `remote()` e diga onde a pessoa pode morar com
  `applicantLocationRequirements('Brazil')`.
- O salário é o que a empresa paga, não uma estimativa.

## Propriedades

O `validate()` checa estas. "Obrigatória" é o que o Google precisa para o recurso. "Recomendada" pode ficar de fora. As
regras de uma propriedade dentro de outra, como `offers.price`, só valem quando a de fora existe.

<!--@include: ../../parts/pt/rules/job-posting.md-->

## Métodos

Os métodos de `StructuredData::jobPosting()`. Valores vazios ficam de fora, e [Como as receitas funcionam](../guide/recipes)
explica o resto. Para qualquer outra propriedade do schema.org, use `with()`.

<!--@include: ../../parts/pt/methods/job-posting.md-->

## Páginas oficiais

- [Documentação do Google](https://developers.google.com/search/docs/appearance/structured-data/job-posting)
- [`JobPosting` no schema.org](https://schema.org/JobPosting)
