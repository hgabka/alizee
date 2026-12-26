<?php

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261226072429 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Muting of notification types (hgabka/notification-bundle 8.2)';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE hg_notification_mute (user_identifier VARCHAR(180) NOT NULL, notice_type VARCHAR(190) NOT NULL, PRIMARY KEY (user_identifier, notice_type)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE hg_notification ADD notice_type VARCHAR(190) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE hg_notification_mute');
        $this->addSql('ALTER TABLE hg_notification DROP notice_type');
    }
}
