# Security policy

## Supported versions

| Version | Security fixes |
|---|---|
| 1.x | Yes |
| 0.x | No |

## Reporting a vulnerability

Do not open a public issue. Use GitHub's private form:
[Report a vulnerability](https://github.com/wilderamorim/structured-data/security/advisories/new).

Say which version you use, what an attacker can do and how to reproduce it. A short piece of code is the best report.
The conversation stays private until there is a fix, and the published advisory credits you, unless you prefer not to
be named.

## What counts

Examples of what this package has to prevent:

- a value given to a node, a recipe or a meta tag that closes its element, or runs code in the page;
- HTML or JSON given to `Reader`, `Validator` or the Artisan command that runs code, opens a file or an address, or
  uses memory or time without limit.

Printing data that the application itself should not publish is not a vulnerability of the package.
