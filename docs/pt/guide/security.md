---
description: Como o pacote impede que o texto de usuários quebre a página, o que fazer com CSP e o que continua sendo com você.
---

# Segurança

## Texto de usuários

JSON dentro de um elemento `<script>` tem uma armadilha. Um nome de produto como `</script><script>alert(1)</script>`
fecha o elemento e executa código, mesmo com o JSON correto. O pacote escreve os caracteres perigosos como códigos, que
os leitores de JSON transformam de volta no texto original:

```php
use ElePHPant\StructuredData\StructuredData;

echo StructuredData::product()->name('</script><script>alert(1)</script>');
```

```html
<script type="application/ld+json">{"@context":"https://schema.org","@type":"Product","name":"\u003C/script\u003E\u003Cscript\u003Ealert(1)\u003C/script\u003E"}</script>
```

O mesmo vale para `&`, `'` e `"`. Num texto que não é UTF-8 válido, só os bytes quebrados são trocados, em vez de perder
o bloco inteiro. Você não precisa escapar nada antes de passar, e nem deve: `htmlspecialchars()` colocaria `&amp;` nos
seus dados.

O texto em si não é alterado nem limpo. HTML numa descrição fica como está, porque algumas propriedades aceitam. Se um
programa seu ler os dados de volta e imprimir, escape lá.

## Meta tags

As [meta tags](./meta-tags#saida-segura) são HTML, não JSON, então o escape é outro: `<`, `>`, `&` e aspas viram entidades no
título e em todos os atributos. Aqui também você não escapa nada antes. `toArray()` devolve os valores **sem** escapar, para
um front-end que faz isso. [Front-end separado](./separate-frontend#mantenha-seguro) mostra os cuidados.

`name()`, `property()` e `link()` recusam nomes de atributo que poderiam executar código, como `onload`. Eles não conferem
para onde um endereço vai: `validate()` aponta os que não são `http` ou `https`.

## Content Security Policy

Se o seu site envia o cabeçalho `Content-Security-Policy` com um nonce, passe o nonce para `toScript()`:

```php
use ElePHPant\StructuredData\StructuredData;

$nonce = 'r4nd0m'; // o do seu cabeçalho, novo a cada resposta

echo StructuredData::website()->name('Example Store')->url('https://example.com/')->toScript($nonce);
```

```html
<script type="application/ld+json" nonce="r4nd0m">{"@context":"https://schema.org","@type":"WebSite","@id":"https://example.com/#website","name":"Example Store","url":"https://example.com/"}</script>
```

No Laravel, a diretiva usa o nonce do Vite, quando existe um.

## Ler páginas de outras pessoas

`Reader` e `Validator` tratam o HTML como hostil. Eles não executam nada, não abrem nenhum endereço encontrado nele e têm
limites de tamanho e de quantidade de valores. Também não baixam páginas: quem entrega o HTML é você.

`php artisan structured-data:validate` baixa, sim, o endereço que você digita. É uma ferramenta de terminal. Não deixe
visitantes escolherem o endereço, porque o seu servidor poderia ser usado para alcançar máquinas da rede interna.

## O que não publicar

Dados estruturados são públicos, como o resto da página. O e-mail, o telefone ou o endereço de uma pessoa só entram se a
página já mostra.

## Relatar uma vulnerabilidade

Use o formulário privado na [aba Security](https://github.com/wilderamorim/structured-data/security/advisories/new) do
repositório, não uma issue pública.
