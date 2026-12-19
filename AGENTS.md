# AGENTS.md

Guidance for AI coding agents working in this repository.

## Overview

**Pezos** (`ziwot/pezos`) is a PHP library for Tezos blockchain interaction:
key handling (Ed25519 / Secp256k1), signing & verification, address validation,
Base58Check encoding, and auto-generated RPC clients.

- Language: **PHP >= 8.3**, requires `ext-sodium` (and `ext-gmp` in CI).
- Type: Composer library (`type: library`), PSR-4 autoloaded.
- License: MIT.

## Repository layout

| Path | Description |
|---|---|
| `src/` | Hand-written library code (small, ~500 lines total) |
| `src/Keys/` | Key classes: `Key`, `PubKey`, `Curve`, `KeyType`, `Ed25519`, `Secp256K1`, `Signature` |
| `src/Http/` | `ClientFactory` and `BaseUriHttpClient` for generated RPC clients |
| `src/Crypto.php` | Base58Check encode/decode, Blake2b and hex helpers |
| `src/Prefix.php` | Tezos address/key/sig prefixes enum with byte arrays and payload lengths |
| `src/Validator.php` | Address / public key validation, returns `ValidationResult` |
| `generated/` | **Auto-generated** Jane OpenAPI clients — do NOT hand-edit |
| `config/` | Jane generator configs (`jane-*.php`) |
| `config/specs/` | Vendored OpenAPI specifications used by the generator |
| `tests/Unit/`, `tests/Integration/` | PHPUnit test suites |
| `Makefile` | All dev tasks (see below) |

## Commands

All tasks go through `make` (run `make help` to list them):

```bash
composer install      # install deps (or: make install)
make up               # start sandbox node (Docker, ghcr.io/tez-capital/tezbox:tezos-v26.0, RPC on :8732)
make down             # stop the sandbox

make test             # all tests (with --testdox)
make test-u           # unit tests only
make test-i           # integration tests only (needs sandbox via `make up`, or NODE_URL set)

vendor/bin/phpunit tests/Unit/Keys/KeyTest.php   # run a single test file

make cs-check         # php-cs-fixer dry run (CI lint step)
make cs-fix           # auto-fix style
make stan             # PHPStan (level max)

make jane-all         # wipe & regenerate all API clients
make jane CONFIG=config/jane-dal-openapi.php   # regenerate one client
make update-specs     # refresh config/specs/ from the official Tezos repo
```

CI runs on pushes and pull requests: `qa.yml` does `composer validate`,
`composer audit`, `cs-check` and `stan`; `tests.yml` runs `test-u` and `test-i`
with `NODE_URL=https://rpc.shadownet.teztnets.com` on PHP 8.3, 8.4 and 8.5.

Integration tests default to `NODE_URL=http://localhost:8732` (see
`phpunit.xml.dist`), matching the `make up` sandbox.

## Conventions

- **`declare(strict_types=1);`** at the top of every PHP file (enforced by fixer).
- php-cs-fixer with `@Symfony` ruleset + extras (see `.php-cs-fixer.dist.php`):
  aligned `=>`/`=` operators, `ordered_class_elements`, native function
  invocation with `\` prefix, no useless else/return. Run `make cs-fix` before
  finishing; `make cs-check` must pass.
- PSR-4 namespaces: `Pezos\` → `src/`, `Pezos\Generated\*\` (never edit).
- Runtime deps are minimal; Jane and PHPStan are require-dev.
- The simulation libraries (`simplito/elliptic-php`, `simplito/bn-php`) are
  untyped: PHPStan runs at max level with `checkImplicitMixed: false`.
- Architecture note: crypto code in `src/` is a PHP port of existing libraries
  (go-tezos, Taquito, ConseilJS, sotez) — when fixing/reimplementing, match
  test vectors from those ecosystems and the tests in `tests/Unit/`.
- Dev workflow (from README): 1. `make up`, 2. TDD with `make test`.

## Gotchas

- `generated/` is regenerated wholesale by `make jane-all` (it `rm -rf`s the
  directory first). Never commit manual edits there; change `config/*.php`
  or the specs in `config/specs/` instead. Regeneration must not change the
  committed output: run `make update-specs && make jane-all` and check
  `git status generated`.
- Generated Jane 8 models expose public typed properties instead of
  getters/setters.
- The sandbox port `8732` must be free before `make up` (container name:
  `sandbox-pezos`).
- `php_errors.log`, `.php-cs-fixer.cache`, `.phpunit.cache`, `.phpstan.cache` are local
  artifacts — don't touch them (some are already gitignored).
