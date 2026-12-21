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

## Scheduled jobs (cron)

The scheduled commands are run by `hgabka/cron-bundle`. The server needs **one cron line**, every minute (the path is the
root of the deployed application, the user is the one that runs the site):

```cron
* * * * * cd /path/to/the/application && php bin/console hgabka:cron:run --env=prod --no-debug >> /dev/null 2>&1
```

The runner starts the jobs that the bundles mark and records every run:

| Job | When | What |
|---|---|---|
| `hgabka:nodes:cron` | every 15 minutes (`*/15`, set in `config/packages/hgabka_cron.yaml`: the editors choose the time of a scheduled publication in steps of 15 minutes) | publishes and unpublishes the pages at their time |
| `hgabka:links:check` | nightly, 03:30 | looks for the broken links of the content |
| `hgabka:links:check --external` | Sunday, 04:00 | the addresses of other sites too (slow); only with `symfony/http-client` |

- **Time zone:** the schedules are read in `Europe/Budapest` (`hgabka_cron.timezone`), whatever the `date.timezone` of the PHP of the server is.
- **Left out:** the jobs of the mail queue (`hgabka:email:send-emails`, `send-messages`) are no jobs here (`hgabka_cron.exclude`); if a project runs the queue with the runner, it removes them from the list.
- **Admin:** *Rendszer / Időzített feladatok* (`/admin/cron/list`): the state of the jobs, the last run, "run now", turning a job on or off, the history. Role: `ROLE_CRON_ADMIN` (part of `ROLE_ADMIN`).
- **Trouble:** one mail to the recipients in `config/packages/hgabka_cron.yaml` (in production, when a job fails, times out, crashes or does not start; not every minute while it lasts).
- **Cron lines the server has already** (for `hgabka:nodes:cron` or the mail queue) may stay: their runs are recorded, and the runner does not start again what the crontab started in its time slice. Remove them when the runner has taken over.
- **Check on the server:** `bin/console hgabka:cron:status` (`--problems`: exit code 1 when a job failed or is overdue).
- **The order of a deploy:** the migration (the `hg_cron_*` tables) before the cron line.

