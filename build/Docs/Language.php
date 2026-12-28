<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Build\Docs;

/**
 * The words of the generated parts of the documentation.
 */
enum Language: string
{
    case English = 'en';
    case Portuguese = 'pt';

    private const TEXTS = [
        'source' => [
            'en' => 'Generated from the rules of the `%1$s` profile, which follow [this Google page](%2$s), checked on %3$s.',
            'pt' => 'Gerado das regras do perfil `%1$s`, que seguem [esta página do Google](%2$s), conferida em %3$s.',
        ],
        'no_rules' => [
            'en' => 'Google requires nothing here, so no property is required or recommended. The general checks still apply: names in the vocabulary, dates and URLs.',
            'pt' => 'O Google não exige nada aqui, então nenhuma propriedade é obrigatória ou recomendada. As checagens gerais continuam valendo: nomes do vocabulário, datas e URLs.',
        ],
        'columns' => [
            'en' => '| Property | Level | What it is | Value |',
            'pt' => '| Propriedade | Nível | O que é | Valor |',
        ],
        'optional' => ['en' => 'Optional', 'pt' => 'Opcional'],
        'required' => ['en' => '**Required**', 'pt' => '**Obrigatória**'],
        'requiredExceptLast' => [
            'en' => '**Required**, except in the last item',
            'pt' => '**Obrigatória**, menos no último item',
        ],
        'recommended' => ['en' => 'Recommended', 'pt' => 'Recomendada'],
        'forbidden' => ['en' => '**Not allowed**', 'pt' => '**Não permitida**'],
        'oneOf' => ['en' => 'At least one of these is **required**: %s', 'pt' => 'Pelo menos uma destas é **obrigatória**: %s'],
        'oneOfRow' => ['en' => '**At least one**, see above', 'pt' => '**Pelo menos uma**, veja acima'],
        'recommendedOneOf' => ['en' => 'At least one of these is recommended: %s', 'pt' => 'Pelo menos uma destas é recomendada: %s'],
        'recommendedOneOfRow' => ['en' => 'At least one recommended, see above', 'pt' => 'Pelo menos uma recomendada, veja acima'],
        'when' => ['en' => 'when %s', 'pt' => 'quando %s'],
        'and' => ['en' => ' and ', 'pt' => ' e '],
        'or' => ['en' => ' or ', 'pt' => ' ou '],
        'full_date' => ['en' => 'ISO 8601 date with year, month and day, such as `2026-12-28` or `2026-12-28T09:30:00-03:00`', 'pt' => 'Data ISO 8601 com ano, mês e dia, como `2026-12-28` ou `2026-12-28T09:30:00-03:00`'],
        'date' => ['en' => 'ISO 8601 date, such as `2026-12-28`', 'pt' => 'Data ISO 8601, como `2026-12-28`'],
        'url' => ['en' => 'Absolute URL', 'pt' => 'URL absoluta'],
        'number' => ['en' => 'Number', 'pt' => 'Número'],
        'min_items' => ['en' => 'At least %s items', 'pt' => 'Pelo menos %s itens'],
        'greater_than' => ['en' => 'Greater than %s', 'pt' => 'Maior que %s'],
        'max_items' => ['en' => 'At most %s items', 'pt' => 'No máximo %s itens'],
        'one_item' => ['en' => 'Only one', 'pt' => 'Só um'],
        'same_type' => ['en' => 'All items of the same type', 'pt' => 'Todos os itens do mesmo tipo'],
        'unique' => ['en' => 'No repeated values', 'pt' => 'Sem valores repetidos'],
        'whole_number' => ['en' => 'Whole number, zero or more', 'pt' => 'Número inteiro, zero ou mais'],
        'between' => ['en' => 'Number from %1$s to %2$s', 'pt' => 'Número de %1$s a %2$s'],
        'value' => ['en' => 'Only %s', 'pt' => 'Só %s'],
        'values' => ['en' => 'One of %s', 'pt' => 'Um destes: %s'],
        'inside' => ['en' => 'Inside `%s`', 'pt' => 'Dentro de `%s`'],
        'inside_type' => ['en' => 'Inside `%1$s`, when it is `%2$s`', 'pt' => 'Dentro de `%1$s`, quando é `%2$s`'],
        'same' => [
            'en' => 'Inside `%1$s`: the same rules as inside `%2$s`.',
            'pt' => 'Dentro de `%1$s`: as mesmas regras de `%2$s`.',
        ],
        'allow_text' => [
            'en' => 'Plain text is accepted too. When it is a node:',
            'pt' => 'Texto simples também é aceito. Quando é um nó:',
        ],
        'or_text' => ['en' => 'Plain text is accepted too', 'pt' => 'Texto simples também é aceito'],
        'present' => ['en' => '`%s` is given', 'pt' => '`%s` é informada'],
        'absent' => ['en' => '`%s` is missing', 'pt' => '`%s` não é informada'],
        'is_equals' => ['en' => '`%1$s` is %2$s', 'pt' => '`%1$s` é %2$s'],
        'is_lacks' => ['en' => '`%1$s` is not %2$s', 'pt' => '`%1$s` não é %2$s'],
        'is_only' => ['en' => '`%1$s` is only %2$s', 'pt' => '`%1$s` é só %2$s'],
        'is_type' => ['en' => '`%1$s` is a %2$s', 'pt' => '`%1$s` é um %2$s'],
        'is_lacksType' => ['en' => '`%1$s` is not a %2$s', 'pt' => '`%1$s` não é um %2$s'],
        'is_greaterThan' => ['en' => '`%1$s` is above %2$s', 'pt' => '`%1$s` é maior que %2$s'],
        'lacks_active_price' => [
            'en' => 'no `priceSpecification` has the price without a `priceType` or a member tier',
            'pt' => 'nenhuma `priceSpecification` traz o preço sem `priceType` ou nível de fidelidade',
        ],
        '@type' => ['en' => 'Name of a schema.org type', 'pt' => 'Nome de um tipo do schema.org'],
        '@id' => ['en' => 'URL', 'pt' => 'URL'],
        'methods' => [
            'en' => '| Method | Arguments |',
            'pt' => '| Método | Argumentos |',
        ],
        'variadic' => ['en' => '`%s`, one or more', 'pt' => '`%s`, um ou mais'],
        'no_arguments' => ['en' => 'none', 'pt' => 'nenhum'],
        'repeatable' => ['en' => 'call it again to add another', 'pt' => 'chame de novo para incluir outro'],
    ];

    /** Patterns that are not a list of values. */
    private const PATTERNS = [
        '~^[A-Z]{2}$~D' => ['en' => 'Two-letter country code, such as `BR`', 'pt' => 'Código do país com duas letras, como `BR`'],
        '~^[A-Z]{3}$~D' => ['en' => 'Three-letter currency code, such as `BRL`', 'pt' => 'Código da moeda com três letras, como `BRL`'],
        '~^[a-z]{2}$~D' => ['en' => 'Two-letter language code, such as `en`', 'pt' => 'Código do idioma com duas letras, como `pt`'],
        '~^\d{13}$~D' => ['en' => 'ISBN of 13 digits', 'pt' => 'ISBN de 13 dígitos'],
        '~^\S+$~uD' => ['en' => 'No spaces', 'pt' => 'Sem espaços'],
        '~^.{1,99}$~Dsu' => ['en' => 'Shorter than 100 characters', 'pt' => 'Menos de 100 caracteres'],
        '~^.{50,5000}$~Dsu' => ['en' => '50 to 5000 characters', 'pt' => 'De 50 a 5000 caracteres'],
        '~^(?!VideoGame$)~' => [
            'en' => 'Needs a second type, such as `MobileApplication`',
            'pt' => 'Precisa de um segundo tipo, como `MobileApplication`',
        ],
        '~^required name=seek_to_second_number$~D' => [
            'en' => 'Only `required name=seek_to_second_number`',
            'pt' => 'Só `required name=seek_to_second_number`',
        ],
        '~^math solver$~iD' => ['en' => 'Only `Math solver`', 'pt' => 'Só `Math solver`'],
        '~\{math_expression_string\}~' => [
            'en' => 'URL with `{math_expression_string}` in it',
            'pt' => 'URL com `{math_expression_string}` no meio',
        ],
        '~^https?://\S*\{seek_to_second_number\}\S*$~D' => [
            'en' => 'URL with `{seek_to_second_number}` in it',
            'pt' => 'URL com `{seek_to_second_number}` no meio',
        ],
        '~^P(?!$)(?!.*\d[.,]\d+[YMWDHS].)(\d+([.,]\d+)?Y)?(\d+([.,]\d+)?M)?(\d+([.,]\d+)?W)?(\d+([.,]\d+)?D)?(T(?=\d)(\d+([.,]\d+)?H)?(\d+([.,]\d+)?M)?(\d+([.,]\d+)?S)?)?$~D' => [
            'en' => 'ISO 8601 duration, such as `PT1H30M`',
            'pt' => 'Duração ISO 8601, como `PT1H30M`',
        ],
        '~^([01]\d|2[0-3]):[0-5]\d(:[0-5]\d(\.\d+)?)?(Z|[+-]\d{2}(:?\d{2})?)?$~D' => [
            'en' => 'Time, such as `08:00`',
            'pt' => 'Horário, como `08:00`',
        ],
        '/^(\.(?:--|-?[_a-zA-Z\x{80}-\x{10FFFF}])[-_a-zA-Z0-9\x{80}-\x{10FFFF}]*)+$/Du' => [
            'en' => 'Class selector, such as `.paywall`',
            'pt' => 'Seletor de classe, como `.paywall`',
        ],
    ];

    /** The data types of schema.org. */
    private const KINDS = [
        'Boolean' => ['en' => 'true or false', 'pt' => 'verdadeiro ou falso'],
        'Date' => ['en' => 'date', 'pt' => 'data'],
        'DateTime' => ['en' => 'date with time', 'pt' => 'data com hora'],
        'Integer' => ['en' => 'whole number', 'pt' => 'número inteiro'],
        'Number' => ['en' => 'number', 'pt' => 'número'],
        'Text' => ['en' => 'text', 'pt' => 'texto'],
        'Time' => ['en' => 'time', 'pt' => 'horário'],
        'URL' => ['en' => 'URL', 'pt' => 'URL'],
    ];

    public function text(string $key, string ...$values): string
    {
        return sprintf(self::TEXTS[$key][$this->value], ...array_values($values));
    }

    public function kind(string $dataType): ?string
    {
        return self::KINDS[$dataType][$this->value] ?? null;
    }

    public function pattern(string $pattern): ?string
    {
        return self::PATTERNS[$pattern][$this->value] ?? null;
    }

    public function date(string $date): string
    {
        return $this === self::English ? $date : implode('/', array_reverse(explode('-', $date)));
    }
}
