---
description: Todos os códigos que um relatório de validação pode ter, o que querem dizer e como resolver.
---

# Códigos de problemas

Cada problema de um [relatório](./validation) tem um `code` que não muda com a mensagem, então o seu programa pode
confiar nele.

## Propriedades que faltam

| Código | Nível | O que é | Como resolver |
|---|---|---|---|
| `missing_required` | Erro | O Google exige esta propriedade. | Informe o valor. Se você não tem, a página não está pronta para este formato. |
| `missing_one_of` | Erro | Pelo menos uma das propriedades do caminho é obrigatória. | Informe uma delas. |
| `missing_recommended` | Aviso | O Google recomenda esta propriedade. | Informe se a página mostra. Se não, ignore o aviso. |
| `min_items` | Erro | A lista tem menos itens do que o Google pede. | Inclua os que estão na página, ou não use a marcação. |
| `max_items` | Erro | A lista tem mais itens do que o Google aceita. | Deixe um deles. |

Um caminho com barras, como `review|aggregateRating|offers`, lista as alternativas.

## Valores errados

| Código | Nível | O que é | Como resolver |
|---|---|---|---|
| `invalid_date` | Erro | A data não está em ISO 8601. | Escreva `2026-12-28` ou `2026-12-28T09:30:00-03:00`, ou passe um `DateTimeInterface`. |
| `invalid_url` | Erro | O endereço não é absoluto. | Comece com `https://`. |
| `invalid_format` | Erro ou aviso | O valor não é um dos que o Google aceita, ou não está no formato esperado. | Veja a coluna Valor na página da receita. |
| `invalid_value` | Erro | O valor precisa ser um número, um número inteiro, ou um número acima de um limite ou dentro de uma faixa. | Escreva `399.90`, não `R$ 399,90`. |
| `duplicate_value` | Erro | Um valor que precisa ser único está repetido, como o endereço de dois itens de um carrossel. | Dê a cada item o seu. |
| `mixed_types` | Erro | Os itens de um carrossel são de tipos diferentes. | Deixe um tipo em cada lista. |
| `not_allowed` | Erro | A propriedade não pode ser usada aqui. | Remova, ou remova a que está em conflito com ela. |
| `unsupported_value` | Erro | O valor não tem forma em JSON, como um objeto qualquer ou um número infinito. | Passe textos, números, booleanos, datas, nós ou listas deles. |

## Vocabulário

| Código | Nível | O que é | Como resolver |
|---|---|---|---|
| `missing_type` | Aviso | O nó não tem `@type`. | Diga o que ele é. |
| `unknown_type` | Aviso | O tipo não existe no schema.org. | Procure um erro de digitação. Maiúsculas contam: `BlogPosting`. |
| `unknown_property` | Aviso | O schema.org não tem esta propriedade para este tipo. | Procure um erro de digitação, ou veja a página do tipo no schema.org. |
| `prefixed_property` | Observação | Uma propriedade foi escrita como `schema:name` ou com o endereço completo. | O validador não interpreta essas formas. Use o nome simples. |
| `types_omitted` | Aviso informativo | Um nó tem mais tipos do que são checados. | Deixe os que o descrevem. |

## Perfis

| Código | Nível | O que é | Como resolver |
|---|---|---|---|
| `unknown_profile` | Erro | Não existe perfil com o nome que você pediu. | As páginas das receitas listam os nomes. |
| `profile_mismatch` | Erro | Os dados não têm nenhum nó do tipo a que o perfil se aplica. | Confira se pediu o perfil certo. |
| `notice` | Observação | Algo sobre o formato, como onde o Google mostra. | Nada. |
| `supporting_node` | Observação | As recomendações de um nó para o qual outros apontam ficaram de fora. | Nada. Valide esse nó sozinho para vê-las. |

## Tags do head

Estes vêm de `meta()->validate()`, nas [meta tags](./meta-tags#confira). Ele também usa `invalid_url` e
`missing_recommended`, das tabelas acima.

| Código | Nível | O que é | Como resolver |
|---|---|---|---|
| `missing_image_alt` | Aviso | Uma imagem não tem texto alternativo. | Diga o que ela mostra: `image(url, alt: '...')`, ou `caption` no `ImageObject` da receita. |
| `invalid_hreflang` | Erro | O código de idioma não existe no formato que o Google lê. | Escreva `pt`, `pt-BR` ou `x-default`. O país de `en-UK` é `GB`. |
| `duplicate_hreflang` | Erro | Um idioma tem dois endereços. | Deixe um. |
| `missing_self_hreflang` | Aviso | A lista de idiomas não tem esta página. | Inclua: cada versão lista também a si mesma. |
| `invalid_locale` | Aviso | `og:locale` não é um idioma e um país. | Escreva `pt_BR`. |
| `type_mismatch` | Aviso | Há tags `article:*` ou `profile:*` numa página de outro tipo. | Mude o `type()`, ou remova as tags. |

## Leitura de páginas e arquivos

| Código | Nível | O que é | Como resolver |
|---|---|---|---|
| `no_json_ld` | Observação | O HTML não tem JSON-LD. | Confira se a página imprime. |
| `invalid_json` | Erro | Um bloco não é um JSON válido. | Corrija o JSON. O caminho diz qual bloco: `script[0]` é o primeiro. |
| `empty_json_ld` | Erro | Um bloco não tem nenhum nó. | Remova ou preencha. |
| `converted_encoding` | Observação | A página não está em UTF-8 e foi convertida. | Nada, embora UTF-8 seja melhor. |
| `unsupported_encoding` | Erro | A codificação da página não pode ser convertida. | Instale a `ext-iconv`, ou sirva a página em UTF-8. |
| `input_too_large` | Erro | A entrada passa dos [limites](./limitations#leitura-de-paginas). | Envie só o JSON-LD, ou uma página menor. |
| `too_many_issues` | Erro | Havia coisa demais para checar e o validador parou. | Corrija os primeiros problemas e rode de novo. |
| `warnings_omitted` | Observação | Há mais avisos do que os listados. | Corrija os primeiros e rode de novo. |
