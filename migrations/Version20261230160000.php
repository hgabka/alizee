<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261230160000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'User management of hgabka/user-bundle: account lock, temporary and forgotten password.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE backend_user ADD failed_logins INT DEFAULT 0 NOT NULL, ADD last_failed_login DATETIME DEFAULT NULL, ADD password_change_required TINYINT DEFAULT 0 NOT NULL, ADD temporary_password_expires_at DATETIME DEFAULT NULL, ADD password_requested_at DATETIME DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE backend_user DROP failed_logins, DROP last_failed_login, DROP password_change_required, DROP temporary_password_expires_at, DROP password_requested_at');
    }
}
