<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261209120147 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Tables of the pagepart-bundle audio, button, download, intro text and video pageparts';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE hg_page_part_audio_page_parts (id INT AUTO_INCREMENT NOT NULL, media_id INT DEFAULT NULL, INDEX IDX_F0DBA88CEA9FDD75 (media_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE hg_page_part_button_page_parts (link_text VARCHAR(255) DEFAULT NULL, link_url VARCHAR(255) DEFAULT NULL, link_new_window TINYINT DEFAULT NULL, type VARCHAR(15) DEFAULT NULL, size VARCHAR(15) DEFAULT NULL, position VARCHAR(15) DEFAULT NULL, id INT AUTO_INCREMENT NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE hg_page_part_download_page_parts (id INT AUTO_INCREMENT NOT NULL, media_id INT DEFAULT NULL, INDEX IDX_C6D2E67AEA9FDD75 (media_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE hg_page_part_intro_text_page_parts (content LONGTEXT DEFAULT NULL, id INT AUTO_INCREMENT NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE hg_page_part_video_page_parts (id INT AUTO_INCREMENT NOT NULL, media_id INT DEFAULT NULL, INDEX IDX_7028E137EA9FDD75 (media_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE hg_page_part_audio_page_parts ADD CONSTRAINT FK_F0DBA88CEA9FDD75 FOREIGN KEY (media_id) REFERENCES hg_media_media (id)');
        $this->addSql('ALTER TABLE hg_page_part_download_page_parts ADD CONSTRAINT FK_C6D2E67AEA9FDD75 FOREIGN KEY (media_id) REFERENCES hg_media_media (id)');
        $this->addSql('ALTER TABLE hg_page_part_video_page_parts ADD CONSTRAINT FK_7028E137EA9FDD75 FOREIGN KEY (media_id) REFERENCES hg_media_media (id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE hg_page_part_audio_page_parts DROP FOREIGN KEY FK_F0DBA88CEA9FDD75');
        $this->addSql('ALTER TABLE hg_page_part_download_page_parts DROP FOREIGN KEY FK_C6D2E67AEA9FDD75');
        $this->addSql('ALTER TABLE hg_page_part_video_page_parts DROP FOREIGN KEY FK_7028E137EA9FDD75');
        $this->addSql('DROP TABLE hg_page_part_audio_page_parts');
        $this->addSql('DROP TABLE hg_page_part_button_page_parts');
        $this->addSql('DROP TABLE hg_page_part_download_page_parts');
        $this->addSql('DROP TABLE hg_page_part_intro_text_page_parts');
        $this->addSql('DROP TABLE hg_page_part_video_page_parts');
    }
}
