---
description: "Um produto, na página dele. Pode ser a sua loja vendendo ou um site que avalia o produto."
---

# Produto

Um produto, na página dele. Pode ser a sua loja vendendo ou um site que avalia o produto.

## Exemplo

<<< ../../../examples/recipes/product.php

## O JSON que sai

<<< ../../parts/json/product.json

## O que o Google faz com isso

O Google tem dois recursos. O **product snippet** é um resultado comum com preço, estrelas ou disponibilidade, e vale
também para avaliações. O **merchant listing** é para páginas em que dá para comprar, aparece também nos resultados de
compras e no Google Imagens, e pede mais dados.

## Bom saber

- Chame `merchantListing()` quando o produto é vendido na página. Ele muda só a checagem do `validate()`, não a saída.
- Escreva o preço como número: `399.90`. Em promoção, informe o preço atual em `price` e o anterior em `listPrice`.
- Quando várias lojas vendem o mesmo produto, use `aggregateOffer()`. Para tamanhos e cores, use [Produto com
  variantes](./product-group).
- Prós e contras são só para avaliações editoriais, nunca para avaliações de clientes nem para a própria loja.

## Propriedades

O `validate()` checa estas. "Obrigatória" é o que o Google precisa para o recurso. "Recomendada" pode ficar de fora. As
regras de uma propriedade dentro de outra, como `offers.price`, só valem quando a de fora existe.

### Como product snippet

<!--@include: ../../parts/pt/rules/product-snippet.md-->

### Como merchant listing

<!--@include: ../../parts/pt/rules/merchant-listing.md-->

## Métodos

Os métodos de `StructuredData::product()`. Valores vazios ficam de fora, e [Como as receitas funcionam](../guide/recipes)
explica o resto. Para qualquer outra propriedade do schema.org, use `with()`.

<!--@include: ../../parts/pt/methods/product.md-->

## Páginas oficiais

- [Documentação do Google: product-snippet](https://developers.google.com/search/docs/appearance/structured-data/product-snippet)
- [Documentação do Google: merchant-listing](https://developers.google.com/search/docs/appearance/structured-data/merchant-listing)
- [`Product` no schema.org](https://schema.org/Product)
