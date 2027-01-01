<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20270101150000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'hgabka/node-bundle 8.28: trash of the pages';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE hg_node_nodes ADD deleted_at DATETIME DEFAULT NULL, ADD deleted_by VARCHAR(190) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE hg_node_nodes DROP deleted_at, DROP deleted_by');
    }
}
