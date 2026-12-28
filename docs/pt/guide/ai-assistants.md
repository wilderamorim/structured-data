---
description: Entregue esta documentação a um assistente de IA em texto puro, com llms.txt, um arquivo com tudo ou uma página por vez.
---

# Usar com assistentes de IA

Um assistente que escreve código para você responde melhor quando tem à mão a documentação da versão que você usa. Este
site tem uma cópia dele mesmo em Markdown, feita a cada publicação, para o assistente não precisar ler HTML.

## Os arquivos

| Arquivo | O que tem | Quando usar |
|---|---|---|
| [`pt/llms.txt`](https://wilderamorim.github.io/structured-data/pt/llms.txt) | A lista de páginas, com uma linha sobre cada uma | O assistente abre links e escolhe o que precisa |
| [`pt/llms-full.txt`](https://wilderamorim.github.io/structured-data/pt/llms-full.txt) | Todas as páginas num arquivo só | Você anexa um arquivo, ou o assistente não abre links. É longo |
| Qualquer página com `.md` no fim | Só aquela página | Você já sabe o assunto |

O endereço de uma página em Markdown é o da página mais `.md`:

```
https://wilderamorim.github.io/structured-data/pt/recipes/product.md
```

Os arquivos em inglês são [`llms.txt`](https://wilderamorim.github.io/structured-data/llms.txt) e
[`llms-full.txt`](https://wilderamorim.github.io/structured-data/llms-full.txt).

## Como pedir

Cole o endereço junto com o pedido:

```
Leia https://wilderamorim.github.io/structured-data/pt/llms.txt e abra as páginas de que precisar.

Meu projeto é em Laravel 13 com Blade. O model Product tem name, price, image_url e stock.
Coloque os dados estruturados e as meta tags na página do produto com elephpant/structured-data.
Não invente valores: deixe de fora o que o model não tem.
```

Num assistente que trabalha dentro do seu projeto, escreva o endereço do `llms.txt` no arquivo de instruções dele, como
`AGENTS.md` ou `CLAUDE.md`, e ele estará lá em toda conversa.

## Confira o que ele escreveu

Um assistente pode chamar um método que não existe ou inventar uma nota para preencher um campo. O pacote mostra os dois:

- todo tipo e todo método tem PHPDoc, então o editor e o PHPStan apontam um nome errado;
- `validate()` diz o que o Google exige e o que falta. Veja [Validação](./validation);
- `php artisan structured-data:validate https://example.com/page` confere a página que foi ao ar.

Nenhum programa sabe se um preço ou uma avaliação é verdade. Isso é com você.

## O que isto não é

- **`llms.txt` não melhora a posição na busca**, nem deste site nem do seu. É [uma proposta](https://llmstxt.org) para
  entregar texto a modelos de linguagem, não algo que a Busca do Google use.
- **Não existe servidor MCP.** Os arquivos são texto puro num endereço público. Nada roda, e não há chave.
- **O pacote não cria um `llms.txt` para o seu site.** Ele escreve dados estruturados e meta tags.
