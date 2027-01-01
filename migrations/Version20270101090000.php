<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20270101090000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'hgabka/media-bundle 8.21: time of the deletion of the media and the folders';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE hg_media_media ADD deleted_at DATETIME DEFAULT NULL');
        $this->addSql('ALTER TABLE hg_media_folders ADD deleted_at DATETIME DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE hg_media_media DROP deleted_at');
        $this->addSql('ALTER TABLE hg_media_folders DROP deleted_at');
    }
}
