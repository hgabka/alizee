#!/usr/bin/env bash
# (Re)creates the `db_test` schema the PHPUnit suite runs against, on the ddev MySQL
# server, by running the real migration chain on an empty database — so the suite
# also proves that a from-scratch `doctrine:migrations:migrate` works.
#
# Usage: tools/setup-test-db.sh        (from the host, ddev must be running)
set -euo pipefail
cd "$(dirname "$0")/.."

URL='mysql://db:db@db:3306/db_test?sslmode=disable&charset=utf8mb4&serverVersion=8.4'

ddev mysql -e "DROP DATABASE IF EXISTS db_test; CREATE DATABASE db_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci; GRANT ALL PRIVILEGES ON db_test.* TO 'db'@'%'; FLUSH PRIVILEGES;"
# The test env itself can't run the migrations: its Messenger transport would create
# `messenger_messages` before the migration that creates it. APP_ENV=dev, pointed at db_test.
ddev exec sh -c "DATABASE_URL='$URL' php bin/console doctrine:migrations:migrate -n"
ddev exec sh -c "DATABASE_URL='$URL' php bin/console doctrine:schema:validate"
echo "db_test is ready — run: ddev exec php bin/phpunit"
