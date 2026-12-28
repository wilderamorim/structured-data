---
description: "Uma página em que o vídeo é o principal, como a página de uma aula ou de um trailer."
---

# Vídeo

Uma página em que o vídeo é o principal, como a página de uma aula ou de um trailer.

## Exemplo

<<< ../../../examples/recipes/video.php

## O JSON que sai

<<< ../../parts/json/video.json

## O que o Google faz com isso

O Google pode mostrar o vídeo com imagem e duração, e com uma lista de momentos principais. Uma transmissão ao vivo
pode ganhar o selo "AO VIVO".

## Bom saber

- Informe `contentUrl()`, o endereço do arquivo, quando tiver. Com um player de outro site, use `embedUrl()`.
- `clip()` marca os momentos que você escolhe. `seekToAction()` deixa o Google encontrá-los. Use um dos dois.
- O endereço em `clip()` precisa abrir o vídeo naquele segundo.
- Para vídeo ao vivo, use `liveBroadcast()` com o início e o fim.

## Propriedades

O `validate()` checa estas. "Obrigatória" é o que o Google precisa para o recurso. "Recomendada" pode ficar de fora. As
regras de uma propriedade dentro de outra, como `offers.price`, só valem quando a de fora existe.

<!--@include: ../../parts/pt/rules/video.md-->

## Métodos

Os métodos de `StructuredData::video()`. Valores vazios ficam de fora, e [Como as receitas funcionam](../guide/recipes)
explica o resto. Para qualquer outra propriedade do schema.org, use `with()`.

<!--@include: ../../parts/pt/methods/video.md-->

## Páginas oficiais

- [Documentação do Google](https://developers.google.com/search/docs/appearance/structured-data/video)
- [`VideoObject` no schema.org](https://schema.org/VideoObject)
