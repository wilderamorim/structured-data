---
description: "Marca os trechos de uma notícia que soam bem em voz alta, como o título e o resumo."
---

# Leitura em voz alta

Marca os trechos de uma notícia que soam bem em voz alta, como o título e o resumo.

## Exemplo

<<< ../../../examples/recipes/speakable.php

## O JSON que sai

<<< ../../parts/json/speakable.json

## O que o Google faz com isso

Recurso em **beta** para usuários nos Estados Unidos com aparelhos Google Home em inglês. Fora disso, não tem efeito.

## Bom saber

- Os artigos têm a mesma coisa no método `speakable()`, então use esta receita só quando a página não tem artigo.
- Escolha trechos curtos, de 20 a 30 segundos de fala.
- Use seletores CSS ou XPath, não os dois.

## Propriedades

O `validate()` checa estas. "Obrigatória" é o que o Google precisa para o recurso. "Recomendada" pode ficar de fora. As
regras de uma propriedade dentro de outra, como `offers.price`, só valem quando a de fora existe.

<!--@include: ../../parts/pt/rules/speakable.md-->

## Métodos

Os métodos de `StructuredData::speakable()`. Valores vazios ficam de fora, e [Como as receitas funcionam](../guide/recipes)
explica o resto. Para qualquer outra propriedade do schema.org, use `with()`.

<!--@include: ../../parts/pt/methods/speakable.md-->

## Páginas oficiais

- [Documentação do Google](https://developers.google.com/search/docs/appearance/structured-data/speakable)
- [`SpeakableSpecification` no schema.org](https://schema.org/SpeakableSpecification)
