---
description: "O site como um todo. Vai na página inicial e diz como o site se chama."
---

# Site

O site como um todo. Vai na página inicial e diz como o site se chama.

## Exemplo

<<< ../../../examples/recipes/website.php

## O JSON que sai

<<< ../../parts/json/website.json

## O que o Google faz com isso

O Google usa para escolher o nome do site que aparece acima do endereço nos resultados. Ele também considera outros
sinais, como o título da página inicial.

## Bom saber

- Coloque só na página inicial. O nome é do domínio inteiro, não de uma pasta.
- Use o nome curto que as pessoas conhecem. Dê outras opções, por ordem de preferência, em `alternateName()`.
- A caixa de busca que o Google mostrava embaixo de um site foi encerrada em 2024, por isso não há método para ela.

## Propriedades

O `validate()` checa estas. "Obrigatória" é o que o Google precisa para o recurso. "Recomendada" pode ficar de fora. As
regras de uma propriedade dentro de outra, como `offers.price`, só valem quando a de fora existe.

<!--@include: ../../parts/pt/rules/website.md-->

## Métodos

Os métodos de `StructuredData::website()`. Valores vazios ficam de fora, e [Como as receitas funcionam](../guide/recipes)
explica o resto. Para qualquer outra propriedade do schema.org, use `with()`.

<!--@include: ../../parts/pt/methods/website.md-->

## Páginas oficiais

- [Documentação do Google](https://developers.google.com/search/docs/appearance/site-names)
- [`WebSite` no schema.org](https://schema.org/WebSite)
