<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20270101110000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'hgabka/media-bundle 8.22: trash of the media library';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE hg_media_media ADD deleted_by VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE hg_media_folders ADD deleted_by VARCHAR(255) DEFAULT NULL, ADD purged TINYINT DEFAULT 0 NOT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE hg_media_media DROP deleted_by');
        $this->addSql('ALTER TABLE hg_media_folders DROP deleted_by, DROP purged');
    }
}
