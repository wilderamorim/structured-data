---
description: "Perguntas e respostas escritas pelo próprio site."
---

# Perguntas frequentes

Perguntas e respostas escritas pelo próprio site.

## Exemplo

<<< ../../../examples/recipes/faq-page.php

## O JSON que sai

<<< ../../parts/json/faq-page.json

## O que o Google faz com isso

**O Google não mostra mais resultados de FAQ.** Ele limitou a sites de governo e de saúde em agosto de 2023 e removeu
em 7 de maio de 2026. A marcação continua válida no schema.org, e outros programas podem ler.

## Bom saber

- Você não precisa remover o que já tem. Não faz mal.
- A resposta pode ter HTML simples, como parágrafos, listas e links.
- Para perguntas que usuários respondem, use a [página de pergunta](./qa-page).

## Propriedades

O `validate()` checa estas. "Obrigatória" é o que o Google precisa para o recurso. "Recomendada" pode ficar de fora. As
regras de uma propriedade dentro de outra, como `offers.price`, só valem quando a de fora existe.

<!--@include: ../../parts/pt/rules/faq-page.md-->

## Métodos

Os métodos de `StructuredData::faqPage()`. Valores vazios ficam de fora, e [Como as receitas funcionam](../guide/recipes)
explica o resto. Para qualquer outra propriedade do schema.org, use `with()`.

<!--@include: ../../parts/pt/methods/faq-page.md-->

## Páginas oficiais

- [Documentação do Google](https://developers.google.com/search/docs/appearance/structured-data/faqpage)
- [`FAQPage` no schema.org](https://schema.org/FAQPage)
