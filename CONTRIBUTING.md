# Contributing

Bug reports, corrections to the documentation and pull requests are welcome. For a large change, open an issue first,
so that we agree on the idea before you spend time on it.

## Set up

You need Docker. The PHP version and the tools are in the container:

```bash
docker compose run --rm php composer install
docker compose run --rm php composer test
docker compose run --rm php composer stan
docker compose run --rm php composer cs
```

`composer cs` fixes the style. Without Docker, use PHP 8.3 or newer and run the same Composer scripts.

## Before you open a pull request

- One subject per pull request, with a test that fails without your change.
- Code, comments and commit messages in English.
- No new runtime dependency.
- Tests, PHPStan and the code style pass.
- The documentation says what changed, in English and in Portuguese. If you write only one of them, say so in the pull
  request.

## Where things are

| Folder | What it has |
|---|---|
| `src/Schema`, `src/Schema.php` | The schema.org types. Generated: do not edit by hand. |
| `src/Recipes` | The recipes. [How to add one](src/Recipes/README.md). |
| `src/Validation/Rules` | Google's rules, as data. [The format](src/Validation/Rules/README.md). |
| `src/Laravel` | The Laravel integration. |
| `build` | The generators of the types and of parts of the documentation. |
| `docs` | The documentation site. |
| `examples` | Examples to open in the browser. The recipe pages show the ones in `examples/recipes`. |

### Google changed a rule

Edit the file in `src/Validation/Rules`, update its `checked` date and run `composer docs`, which writes the tables of
the documentation. Put the address of the Google page in the pull request.

### A new version of schema.org

Put the new file in `build/vocabulary`, change the version in `bin/generate` and run `composer generate`.

## Documentation

```bash
docker compose run --rm docs npm ci
docker compose run --rm --service-ports docs npm run dev
```

Open `http://localhost:5173/structured-data/`.

The test suite runs the PHP code of every page. A `json`, `html` or `text` block after a `php` block has to be what that
code prints. The rules are in `tests/Docs/MarkdownPage.php`.

The build also writes a Markdown copy of each page, `llms.txt` and `llms-full.txt` (`docs/.vitepress/llms.mts`). It stops
when a page is missing in the sidebar or a link points to nothing.

`docs/parts` is written by `composer docs`: the property tables come from the rules, and the JSON from
`examples/recipes`. Do not edit it by hand.

## Vulnerabilities

Report them in private, as [SECURITY.md](SECURITY.md) explains.
