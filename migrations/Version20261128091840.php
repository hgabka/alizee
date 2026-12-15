<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261128091840 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add user_class and original_user_class to the logger tables';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE hg_logger_log_action ADD user_class VARCHAR(255) DEFAULT NULL, ADD original_user_class VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE hg_logger_log_column ADD user_class VARCHAR(255) DEFAULT NULL, ADD original_user_class VARCHAR(255) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE hg_logger_log_action DROP user_class, DROP original_user_class');
        $this->addSql('ALTER TABLE hg_logger_log_column DROP user_class, DROP original_user_class');
    }
}
