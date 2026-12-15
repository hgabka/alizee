# hgabka/sf8-skeleton

Symfony 8 starter with the `hgabka/*` bundles (node, media, settings, email, ...).
Conventions and the quality gate: see `CLAUDE.md`.

## New project

Needs PHP 8.4 and SSH access to GitHub on the host. `--prefer-source` is required because the repository is private
(the GitHub zip download would 404).

```bash
composer create-project hgabka/sf8-skeleton projektnev --prefer-source \
  --repository='{"type":"vcs","url":"git@github.com:hgabka/sf8scratch.git"}'
```

`bin/init-project` runs automatically afterwards: it renames the project (`.ddev/config.yaml`, `package.json`),
generates a new `APP_SECRET`, removes the scratch-only files and runs `git init` (files staged, no commit).

Then:

```bash
cd projektnev
ddev start && ddev composer install
ddev exec yarn install
ddev exec 'php bin/console doctrine:migrations:migrate'
```

Adjust `DATABASE_URL` and `ROUTER_REQUEST_HOST` in `.env` for the new project.

## Checks

```bash
ddev csfix --dry-run
ddev exec "vendor/bin/phpstan analyse"
ddev exec "php bin/phpunit"
```
