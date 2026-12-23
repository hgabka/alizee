<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261223150000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE hg_notification (id INT AUTO_INCREMENT NOT NULL, notice_key VARCHAR(190) NOT NULL, title VARCHAR(255) NOT NULL, params JSON NOT NULL, domain VARCHAR(100) NOT NULL, severity SMALLINT NOT NULL, detail VARCHAR(500) DEFAULT NULL, route VARCHAR(190) DEFAULT NULL, route_params JSON NOT NULL, role VARCHAR(100) DEFAULT NULL, occurrences INT NOT NULL, renewed_occurrence INT NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, resolved_at DATETIME DEFAULT NULL, INDEX hg_notification_key_idx (notice_key, resolved_at), INDEX hg_notification_updated_idx (updated_at), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE hg_notification_read (user_identifier VARCHAR(180) NOT NULL, seen_occurrences INT NOT NULL, shown_count INT NOT NULL, read_at DATETIME NOT NULL, notification_id INT NOT NULL, INDEX hg_notification_read_user_idx (user_identifier), INDEX IDX_176DDFA5EF1A9D84 (notification_id), PRIMARY KEY (notification_id, user_identifier)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE hg_notification_recipient (user_identifier VARCHAR(180) NOT NULL, notification_id INT NOT NULL, INDEX hg_notification_recipient_user_idx (user_identifier), INDEX IDX_33A932A7EF1A9D84 (notification_id), PRIMARY KEY (notification_id, user_identifier)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE hg_notification_read ADD CONSTRAINT FK_176DDFA5EF1A9D84 FOREIGN KEY (notification_id) REFERENCES hg_notification (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE hg_notification_recipient ADD CONSTRAINT FK_33A932A7EF1A9D84 FOREIGN KEY (notification_id) REFERENCES hg_notification (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE hg_notification_read DROP FOREIGN KEY FK_176DDFA5EF1A9D84');
        $this->addSql('ALTER TABLE hg_notification_recipient DROP FOREIGN KEY FK_33A932A7EF1A9D84');
        $this->addSql('DROP TABLE hg_notification');
        $this->addSql('DROP TABLE hg_notification_read');
        $this->addSql('DROP TABLE hg_notification_recipient');
    }
}
