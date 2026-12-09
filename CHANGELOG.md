# Changelog

All notable changes to PAM Skeleton are documented in this file.

## 2.1.2 - 2026-12-09

- Retired: the package is marked abandoned on Packagist, with
  `pushinbr/nimbus-skeleton` as its replacement, and the README says how to
  start a new API with `pam init my-api --template api`.
- `composer create-project` prints the same notice when it ends (Composer does
  not warn about an abandoned root package) and leaves the `abandoned` flag out
  of the new application's `composer.json`.
- README: the "Start here" steps, which created a Nimbus app with `pam init`
  and called a `dev` script that does not exist, became "Existing projects".

## 2.1.1 - 2026-12-02

- Documentation links point to https://pamphp.com. No code changes.

## 2.1.0 - 2026-11-18

- Persist products with the Arcano ORM (`pushinbr/arcano`): `Product` is an
  `#[Entity]`, `ArcanoProductRepository` replaces the Eloquent repository and
  `bin/migrate` runs, generates, reverts and lists Arcano migrations and builds
  the schema cache.
- Require `pushinbr/pam-http` 2.1 for the Arcano integration.

## 2.0.1 - 2026-08-22

- Require the permanent `pushinbr/pam-http-psr` interoperability package.
- Require `pushinbr/pam-http-testing` for the generated in-process test suite.
- Preserve PHP 8.5 as the generated application's default runtime.

## 2.0.0 - 2026-08-21

- Make PHP 8.5 the default application runtime.
- Replace `pushinbr/pam-api` with `pushinbr/pam-http` 2.x.
- Replace `pushinbr/pam-psr-bridge` with `pushinbr/pam-psr`.
- Require canonical PAM Socket and PAM Testing releases without legacy
  dependencies.
- Standardize the PAM-first Composer installation guide.

## 1.0.2 - 2026-08-20

- Preserve the original starter before the Composer ecosystem migration.
