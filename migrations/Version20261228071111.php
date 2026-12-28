<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261228071111 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Indexes of the log tables (hgabka/logger-bundle 8.12)';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE INDEX record_action_idx ON hg_logger_log_action (entity_class, foreign_id)');
        $this->addSql('CREATE INDEX created_at_action_idx ON hg_logger_log_action (created_at)');
        $this->addSql('CREATE INDEX record_column_idx ON hg_logger_log_column (entity_class, foreign_id)');
        $this->addSql('CREATE INDEX created_at_column_idx ON hg_logger_log_column (created_at)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP INDEX record_action_idx ON hg_logger_log_action');
        $this->addSql('DROP INDEX created_at_action_idx ON hg_logger_log_action');
        $this->addSql('DROP INDEX record_column_idx ON hg_logger_log_column');
        $this->addSql('DROP INDEX created_at_column_idx ON hg_logger_log_column');
    }
}
