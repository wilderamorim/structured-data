---
description: O que o pacote não faz e os casos em que o resultado pode surpreender.
---

# Limitações

## Fora do escopo

- Sitemap, `robots.txt` e favicon. Use outro pacote para isso. Eles não conflitam com este.
- Campos de SEO salvos no banco. Os valores vêm dos seus models; o pacote não tem tabela.
- Criar ou medir a imagem que as redes sociais mostram.
- Microdata e RDFa. O pacote escreve e lê só JSON-LD.
- Consultar o Google. O validador aplica as regras documentadas. Ele não sabe se a página foi indexada nem se vai ter
  resultado especial. A referência é o [Teste de pesquisa aprimorada](https://search.google.com/test/rich-results).

## Tamanho da instalação

O pacote ocupa cerca de 9 MB em disco, quase tudo com os tipos do schema.org. O PHP carrega só as classes que você usa.

## Datas precisam estar em ISO 8601

`28/12/2026` sai como veio e é apontada como erro. O pacote não converte.

## As regras de carrossel são opcionais

Num `Graph`, ou em dados lidos de uma página, um `ItemList` não é checado como carrossel a menos que você peça o perfil.
A página [Validação](./validation#quais-regras-sao-usadas) mostra como.

## Uma referência substitui a cópia aninhada

No Laravel, a página tem um nó por `@id`. Quando um nó com identificador está dentro de outro e também existe no topo da
página, a cópia de dentro vira uma referência:

- a página deixa de repetir a mesma organização em cada nó, que é o objetivo;
- o que só a cópia de dentro dizia vai para o nó do topo. Se a organização dentro do artigo tem `email` e a que você
  incluiu não tem, a organização da página passa a ter o e-mail;
- onde as duas dizem coisas diferentes, vale o nó do topo e o valor da cópia de dentro se perde. Com várias cópias, a
  primeira que tem a propriedade é a que vale. Listas não são somadas.

## As regras de merchant listing não acompanham os dados

`product()->merchantListing()` muda o que `validate()` faz naquela receita. Se você colocar o produto num `Graph` e
validar o grafo, ele é julgado como product snippet. Peça o perfil ali: `validate('merchant-listing')`.

## Nomes com prefixo não são interpretados

JSON-LD permite `schema:name` ou `https://schema.org/name` como nome de propriedade. O validador lê esses nomes como
propriedades desconhecidas e avisa com a observação `prefixed_property`. Um `@context` diferente do schema.org não é
interpretado.

## Leitura de páginas

- Até 10 MB de HTML ou JSON.
- Até 50.000 valores em todo o JSON-LD da página.
- A página não é executada. Dados estruturados criados por JavaScript no navegador não estão no HTML e não são vistos.
- UTF-8 e Windows-1252 sempre funcionam. Outras codificações precisam da `ext-iconv`.
- O HTML é varrido atrás de elementos `script`, não interpretado por inteiro. Em raros casos de HTML quebrado, o
  navegador pode ver algo diferente.

## Modos de validação do Laravel

`log` e `throw` valem para as regras. Um valor que não pode ser impresso, como um objeto sem forma de texto, é um erro do
seu código e lança exceção em qualquer modo, até em `off`.

## Nem toda diretriz é uma regra

Algumas exigências do Google não podem ser checadas olhando os dados: proporção de imagens, conteúdo visível na página,
quem pode usar um formato. As páginas das receitas citam as importantes.
