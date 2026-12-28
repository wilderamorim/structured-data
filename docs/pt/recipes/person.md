---
description: "Uma pessoa. Você vai usar quase sempre dentro de outras receitas: como autor de um artigo ou como assunto de uma página de perfil."
---

# Pessoa

Uma pessoa. Você vai usar quase sempre dentro de outras receitas: como autor de um artigo ou como assunto de uma
[página de perfil](./profile-page).

## Exemplo

<<< ../../../examples/recipes/person.php

## O JSON que sai

<<< ../../parts/json/person.json

## O que o Google faz com isso

O Google não tem recurso para uma pessoa sozinha. Ele lê uma pessoa como autora ou como assunto principal de uma
página de perfil.

## Bom saber

- Publique apenas o que a página já mostra sobre a pessoa.
- Passe a receita para `author()`, `mainEntity()` ou `performer()` de outra receita.

## Propriedades

O Google não tem regras para uma pessoa sozinha. Dentro de outra receita, a página dela lista o que é pedido da pessoa.
As checagens gerais continuam valendo: nomes do vocabulário, datas e URLs.

## Métodos

Os métodos de `StructuredData::person()`. Valores vazios ficam de fora, e [Como as receitas funcionam](../guide/recipes)
explica o resto. Para qualquer outra propriedade do schema.org, use `with()`.

<!--@include: ../../parts/pt/methods/person.md-->

## Páginas oficiais

- [Documentação do Google](https://developers.google.com/search/docs/appearance/structured-data/profile-page)
- [`Person` no schema.org](https://schema.org/Person)
