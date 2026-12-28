---
description: "Uma lista de páginas do seu site, todas do mesmo tipo: receitas culinárias, filmes, cursos ou restaurantes."
---

# Carrossel

Uma lista de páginas do seu site, todas do mesmo tipo: receitas culinárias, filmes, cursos ou restaurantes.

## Exemplo

<<< ../../../examples/recipes/carousel.php

## O JSON que sai

<<< ../../parts/json/carousel.json

## O que o Google faz com isso

O Google pode mostrar os itens lado a lado num só resultado. Produtos e eventos não são aceitos aqui. Existe uma
versão beta para negócios locais, produtos e eventos no Espaço Econômico Europeu, na Turquia e na África do Sul.

## Bom saber

- Há dois jeitos. Dê endereços quando cada item tem página e marcação próprias. Dê receitas inteiras, como
  `StructuredData::movie()`, quando está tudo numa página só.
- Todos os itens precisam ser do mesmo tipo e estar na ordem da página.
- Chame `beta()` para checar a lista com as regras da versão beta.
- A receita se checa sozinha. Dentro de um grafo, peça as regras: `validate('carousel')`.

## Propriedades

O `validate()` checa estas. "Obrigatória" é o que o Google precisa para o recurso. "Recomendada" pode ficar de fora. As
regras de uma propriedade dentro de outra, como `offers.price`, só valem quando a de fora existe.

### O carrossel

<!--@include: ../../parts/pt/rules/carousel.md-->

### A versão beta

<!--@include: ../../parts/pt/rules/carousel-beta.md-->

## Métodos

Os métodos de `StructuredData::carousel()`. Valores vazios ficam de fora, e [Como as receitas funcionam](../guide/recipes)
explica o resto. Para qualquer outra propriedade do schema.org, use `with()`.

<!--@include: ../../parts/pt/methods/carousel.md-->

## Páginas oficiais

- [Documentação do Google: carousel](https://developers.google.com/search/docs/appearance/structured-data/carousel)
- [Documentação do Google: carousels-beta](https://developers.google.com/search/docs/appearance/structured-data/carousels-beta)
- [`ItemList` no schema.org](https://schema.org/ItemList)
