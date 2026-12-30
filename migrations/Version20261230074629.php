<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261230074629 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE hg_logger_log_login (id INT AUTO_INCREMENT NOT NULL, event VARCHAR(20) NOT NULL, firewall VARCHAR(100) DEFAULT NULL, username VARCHAR(255) DEFAULT NULL, user_id INT DEFAULT NULL, user_class VARCHAR(255) DEFAULT NULL, original_username VARCHAR(255) DEFAULT NULL, original_user_id INT DEFAULT NULL, original_user_class VARCHAR(255) DEFAULT NULL, success TINYINT NOT NULL, reason VARCHAR(255) DEFAULT NULL, client_ip VARCHAR(255) DEFAULT NULL, user_agent LONGTEXT DEFAULT NULL, restricted_role VARCHAR(100) DEFAULT NULL, created_at DATETIME NOT NULL, INDEX user_login_idx (user_id), INDEX created_at_login_idx (created_at), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE hg_logger_log_action ADD restricted_role VARCHAR(100) DEFAULT NULL');
        $this->addSql('ALTER TABLE hg_logger_log_column ADD restricted_role VARCHAR(100) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE hg_logger_log_login');
        $this->addSql('ALTER TABLE hg_logger_log_action DROP restricted_role');
        $this->addSql('ALTER TABLE hg_logger_log_column DROP restricted_role');
    }
}
