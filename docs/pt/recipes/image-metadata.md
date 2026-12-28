---
description: "A licença e o crédito de uma foto ou ilustração."
---

# Metadados de imagem

A licença e o crédito de uma foto ou ilustração.

## Exemplo

<<< ../../../examples/recipes/image-metadata.php

## O JSON que sai

<<< ../../parts/json/image-metadata.json

## O que o Google faz com isso

O Google Imagens pode mostrar quem fez a imagem e, com `license()`, o selo "Licenciável" e o link para consegui-la.

## Bom saber

- É para páginas que mostram a imagem, um bloco para cada imagem. Junte várias num [grafo](../guide/graph).
- O validador só checa uma imagem sozinha quando ela tem licença, já que um logotipo também é imagem.

## Propriedades

O `validate()` checa estas. "Obrigatória" é o que o Google precisa para o recurso. "Recomendada" pode ficar de fora. As
regras de uma propriedade dentro de outra, como `offers.price`, só valem quando a de fora existe.

<!--@include: ../../parts/pt/rules/image-metadata.md-->

## Métodos

Os métodos de `StructuredData::imageMetadata()`. Valores vazios ficam de fora, e [Como as receitas funcionam](../guide/recipes)
explica o resto. Para qualquer outra propriedade do schema.org, use `with()`.

<!--@include: ../../parts/pt/methods/image-metadata.md-->

## Páginas oficiais

- [Documentação do Google](https://developers.google.com/search/docs/appearance/structured-data/image-license-metadata)
- [`ImageObject` no schema.org](https://schema.org/ImageObject)
