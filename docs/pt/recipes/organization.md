---
description: "A empresa, instituição ou projeto por trás do site. Costuma ficar na página inicial ou na página 'quem somos'."
---

# Organização

A empresa, instituição ou projeto por trás do site. Costuma ficar na página inicial ou na página "quem somos".

## Exemplo

<<< ../../../examples/recipes/organization.php

## O JSON que sai

<<< ../../parts/json/organization.json

## O que o Google faz com isso

O Google pode usar o logotipo, os contatos e os identificadores no painel de conhecimento e para diferenciar a empresa
de outras. Nada é obrigatório.

## Bom saber

- O Google recomenda cerca de vinte propriedades. Informe as que existem na sua empresa e ignore os outros avisos.
- O logotipo precisa ter pelo menos 112 por 112 pixels.
- Se os clientes vão até o seu endereço, use [Negócio local](./local-business), que também é uma organização.
- Se for uma loja, inclua aqui as políticas de [devolução](./return-policy) e de [frete](./shipping-policy).

## Propriedades

O `validate()` checa estas. "Obrigatória" é o que o Google precisa para o recurso. "Recomendada" pode ficar de fora. As
regras de uma propriedade dentro de outra, como `offers.price`, só valem quando a de fora existe.

<!--@include: ../../parts/pt/rules/organization.md-->

## Métodos

Os métodos de `StructuredData::organization()`. Valores vazios ficam de fora, e [Como as receitas funcionam](../guide/recipes)
explica o resto. Para qualquer outra propriedade do schema.org, use `with()`.

<!--@include: ../../parts/pt/methods/organization.md-->

## Páginas oficiais

- [Documentação do Google](https://developers.google.com/search/docs/appearance/structured-data/organization)
- [`Organization` no schema.org](https://schema.org/Organization)
