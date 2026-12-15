<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261215123634 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE hg_menu_menu (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(100) NOT NULL, locale VARCHAR(10) NOT NULL, root_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_37385C9479066886 (root_id), UNIQUE INDEX uniq_hg_menu_name_locale (name, locale), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE hg_menu_menu_item (title VARCHAR(255) DEFAULT NULL, url LONGTEXT DEFAULT NULL, new_window TINYINT DEFAULT 0 NOT NULL, online TINYINT DEFAULT 1 NOT NULL, lft INT NOT NULL, lvl INT NOT NULL, rgt INT NOT NULL, id INT AUTO_INCREMENT NOT NULL, root_id INT DEFAULT NULL, parent_id INT DEFAULT NULL, INDEX IDX_5D1C70D379066886 (root_id), INDEX IDX_5D1C70D3727ACA70 (parent_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE hg_menu_menu ADD CONSTRAINT FK_37385C9479066886 FOREIGN KEY (root_id) REFERENCES hg_menu_menu_item (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE hg_menu_menu_item ADD CONSTRAINT FK_5D1C70D379066886 FOREIGN KEY (root_id) REFERENCES hg_menu_menu_item (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE hg_menu_menu_item ADD CONSTRAINT FK_5D1C70D3727ACA70 FOREIGN KEY (parent_id) REFERENCES hg_menu_menu_item (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE hg_menu_menu DROP FOREIGN KEY FK_37385C9479066886');
        $this->addSql('ALTER TABLE hg_menu_menu_item DROP FOREIGN KEY FK_5D1C70D379066886');
        $this->addSql('ALTER TABLE hg_menu_menu_item DROP FOREIGN KEY FK_5D1C70D3727ACA70');
        $this->addSql('DROP TABLE hg_menu_menu');
        $this->addSql('DROP TABLE hg_menu_menu_item');
    }
}
