---
description: "Um artigo é um texto com título, autor e data: um guia, uma entrevista, uma explicação. Use esta receita quando o texto não for post de blog nem notícia."
---

# Artigo

Um artigo é um texto com título, autor e data: um guia, uma entrevista, uma explicação. Use esta receita quando o
texto não for post de blog nem notícia.

## Exemplo

<<< ../../../examples/recipes/article.php

## O JSON que sai

<<< ../../parts/json/article.json

## O que o Google faz com isso

O Google pode mostrar título, imagem e data melhores para a página na busca e no Google Notícias. Ele não exige
nenhuma propriedade, então cada recomendação que você segue ajuda, mas não é obrigação.

## Bom saber

- Informe só o nome do autor, sem cargo e sem "por". O cargo vai em `jobTitle`.
- Aponte o autor para uma página que diga quem é a pessoa. Isso ajuda o Google a separar duas pessoas com o mesmo
  nome.
- Chame `author()` uma vez para cada autor.

## Propriedades

O `validate()` checa estas. "Obrigatória" é o que o Google precisa para o recurso. "Recomendada" pode ficar de fora. As
regras de uma propriedade dentro de outra, como `offers.price`, só valem quando a de fora existe.

<!--@include: ../../parts/pt/rules/article.md-->

## Métodos

Os métodos de `StructuredData::article()`. Valores vazios ficam de fora, e [Como as receitas funcionam](../guide/recipes)
explica o resto. Para qualquer outra propriedade do schema.org, use `with()`.

<!--@include: ../../parts/pt/methods/article.md-->

## Páginas oficiais

- [Documentação do Google](https://developers.google.com/search/docs/appearance/structured-data/article)
- [`Article` no schema.org](https://schema.org/Article)
