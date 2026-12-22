<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261222163521 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Pagepart schedule: visible_from, visible_until on the pagepart refs';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE hg_page_part_page_part_refs ADD visible_from DATETIME DEFAULT NULL, ADD visible_until DATETIME DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE hg_page_part_page_part_refs DROP visible_from, DROP visible_until');
    }
}
