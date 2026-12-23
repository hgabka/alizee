<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261223063250 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE hg_media_media ADD content_hash VARCHAR(64) DEFAULT NULL');
        $this->addSql('CREATE INDEX idx_media_content_hash ON hg_media_media (content_hash)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP INDEX idx_media_content_hash ON hg_media_media');
        $this->addSql('ALTER TABLE hg_media_media DROP content_hash');
    }
}
