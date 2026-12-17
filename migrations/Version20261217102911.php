<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261217102911 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Missing page log, automatic redirects and index on the redirect origin';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE hg_settings_not_found (id INT AUTO_INCREMENT NOT NULL, domain VARCHAR(191) NOT NULL, path VARCHAR(255) NOT NULL, hits INT NOT NULL, referer VARCHAR(500) DEFAULT NULL, first_seen_at DATETIME NOT NULL, last_seen_at DATETIME NOT NULL, INDEX idx_hg_settings_not_found_last_seen (last_seen_at), UNIQUE INDEX uniq_hg_settings_not_found_address (domain, path), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE hg_settings_redirect ADD automatic TINYINT DEFAULT 0 NOT NULL');
        $this->addSql('CREATE INDEX idx_hg_settings_redirect_origin ON hg_settings_redirect (origin)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE hg_settings_not_found');
        $this->addSql('DROP INDEX idx_hg_settings_redirect_origin ON hg_settings_redirect');
        $this->addSql('ALTER TABLE hg_settings_redirect DROP automatic');
    }
}
