---
description: O que são dados estruturados, o que os buscadores fazem com eles e o que eles não fazem, para quem nunca usou.
---

# O que são dados estruturados?

Quem abre a página de um produto vê um nome, uma foto e um preço, e sabe o que é cada coisa. Um programa vê texto e
imagens. Ele precisa adivinhar que `399,90` é o preço e que `42` é o tamanho do tênis.

Dados estruturados são um pequeno bloco de informações com etiqueta que você coloca na página para os programas lerem:

<!-- no-test: an illustration -->
```html
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Product",
  "name": "Runner One",
  "offers": { "@type": "Offer", "price": 399.90, "priceCurrency": "BRL" }
}
</script>
```

O visitante não vê esse bloco. Ele diz o mesmo que a página, de um jeito que não depende de adivinhação.

## Três nomes que você vai encontrar

- **schema.org** é o dicionário. Ele define tipos, como `Product` (produto) e `Event` (evento), e as propriedades de
  cada um, como `name` (nome) e `price` (preço). Foi criado por Google, Microsoft, Yahoo e Yandex, e qualquer pessoa
  pode usar. Os termos são sempre em inglês, mesmo num site em português.
- **JSON-LD** é o jeito de escrever: JSON dentro de um elemento `<script type="application/ld+json">`. É o formato que
  o Google recomenda e o que este pacote gera.
- **Resultados especiais** (*rich results*) são os resultados de busca com algo a mais, como estrelas, preço ou tempo
  de preparo. O Google monta parte deles com dados estruturados.

## O que você ganha

Com as informações obrigatórias, a página pode aparecer como resultado especial, se o Google tiver um para aquele tipo
de conteúdo e decidir mostrar. Outros programas leem os mesmos dados: outros buscadores, serviços de compras,
assistentes.

::: warning O que eles não fazem
Dados estruturados não melhoram a posição da página. O Google também não promete mostrar um resultado especial, nem
mesmo quando a marcação não tem erros. Alguns tipos de página, como a de serviços, não têm resultado especial nenhum.
A página de cada receita deste site diz o que o Google faz com aquele tipo.
:::

## Regras para seguir

Elas vêm das [diretrizes gerais](https://developers.google.com/search/docs/appearance/structured-data/sd-policies) do
Google. Nenhum programa consegue checar por você:

- Descreva só o que o visitante vê na página. Uma nota que não aparece na página não entra na marcação.
- Coloque a marcação na página de que ela fala. A página inicial não é lugar para os dados de todos os produtos.
- Nunca invente avaliações, preços ou datas.
- Deixe os buscadores abrirem a página e as imagens dela.

Uma página que descumpre as diretrizes pode perder os resultados especiais.

## Próximo passo

Siga os [Primeiros passos](./getting-started) para colocar o primeiro bloco numa página, ou abra
[Qual receita usar](./choosing-a-recipe) para achar a da sua.
