---
description: "Um produto vendido em mais de um tamanho, cor ou material. O grupo diz o que é comum, e cada variante diz o que é só dela."
---

# Produto com variantes

Um produto vendido em mais de um tamanho, cor ou material. O grupo diz o que é comum, e cada variante diz o que é só
dela.

## Exemplo

<<< ../../../examples/recipes/product-group.php

## O JSON que sai

<<< ../../parts/json/product-group.json

## O que o Google faz com isso

O Google entende que as variantes são o mesmo produto e pode mostrar as opções. Os recursos são os mesmos de um
[produto](./product).

## Bom saber

- Cada variante precisa do próprio `sku()` ou código de barras.
- Quando cada variante tem página própria, descreva a da página e dê só o endereço das outras: `->variant($atual,
  'https://example.com/shoes/runner-one-green')`.
- Chame `merchantListing()` para checar cada variante com as regras mais exigentes.

## Propriedades

O `validate()` checa estas. "Obrigatória" é o que o Google precisa para o recurso. "Recomendada" pode ficar de fora. As
regras de uma propriedade dentro de outra, como `offers.price`, só valem quando a de fora existe.

### O grupo

<!--@include: ../../parts/pt/rules/product-group.md-->

### Quando as variantes são vendidas na página

<!--@include: ../../parts/pt/rules/product-group-merchant-listing.md-->

## Métodos

Os métodos de `StructuredData::productGroup()`. Valores vazios ficam de fora, e [Como as receitas funcionam](../guide/recipes)
explica o resto. Para qualquer outra propriedade do schema.org, use `with()`.

<!--@include: ../../parts/pt/methods/product-group.md-->

## Páginas oficiais

- [Documentação do Google](https://developers.google.com/search/docs/appearance/structured-data/product-variants)
- [`ProductGroup` no schema.org](https://schema.org/ProductGroup)
