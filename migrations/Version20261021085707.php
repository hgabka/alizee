<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261021085707 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Sync the schema with the current bundle mappings (JSON/LONGBLOB columns, messenger and remember-me tables)';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE hg_email_attachment CHANGE content content LONGBLOB DEFAULT NULL');
        $this->addSql('ALTER TABLE hg_email_email_queue CHANGE message_embeds message_embeds JSON DEFAULT NULL, CHANGE mail_headers mail_headers JSON DEFAULT NULL');
        $this->addSql('ALTER TABLE hg_email_email_template CHANGE to_data to_data JSON DEFAULT NULL, CHANGE cc_data cc_data JSON DEFAULT NULL, CHANGE bcc_data bcc_data JSON DEFAULT NULL');
        $this->addSql('ALTER TABLE hg_email_message CHANGE to_data to_data JSON DEFAULT NULL, CHANGE cc_data cc_data JSON DEFAULT NULL, CHANGE bcc_data bcc_data JSON DEFAULT NULL');
        $this->addSql('ALTER TABLE hg_logger_log_column CHANGE old_value old_value LONGBLOB DEFAULT NULL, CHANGE new_value new_value LONGBLOB DEFAULT NULL');
        $this->addSql('ALTER TABLE hg_media_media CHANGE metadata metadata JSON NOT NULL');
        $this->addSql('DROP INDEX IDX_75EA56E016BA31DB ON messenger_messages');
        $this->addSql('DROP INDEX IDX_75EA56E0E3BD61CE ON messenger_messages');
        $this->addSql('DROP INDEX IDX_75EA56E0FB7336F0 ON messenger_messages');
        $this->addSql('ALTER TABLE messenger_messages CHANGE created_at created_at DATETIME NOT NULL, CHANGE available_at available_at DATETIME NOT NULL, CHANGE delivered_at delivered_at DATETIME DEFAULT NULL');
        $this->addSql('CREATE INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 ON messenger_messages (queue_name, available_at, delivered_at, id)');
        $this->addSql('ALTER TABLE rememberme_token CHANGE lastUsed lastUsed DATETIME NOT NULL, CHANGE class class VARCHAR(100) DEFAULT \'\' NOT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE hg_email_attachment CHANGE content content LONGBLOB DEFAULT NULL COMMENT \'(DC2Type:hg_utils_longblob)\'');
        $this->addSql('ALTER TABLE hg_email_email_queue CHANGE message_embeds message_embeds LONGTEXT DEFAULT NULL COMMENT \'(DC2Type:array)\', CHANGE mail_headers mail_headers LONGTEXT DEFAULT NULL COMMENT \'(DC2Type:array)\'');
        $this->addSql('ALTER TABLE hg_email_email_template CHANGE to_data to_data LONGTEXT DEFAULT NULL COMMENT \'(DC2Type:array)\', CHANGE cc_data cc_data LONGTEXT DEFAULT NULL COMMENT \'(DC2Type:array)\', CHANGE bcc_data bcc_data LONGTEXT DEFAULT NULL COMMENT \'(DC2Type:array)\'');
        $this->addSql('ALTER TABLE hg_email_message CHANGE to_data to_data LONGTEXT DEFAULT NULL COMMENT \'(DC2Type:array)\', CHANGE cc_data cc_data LONGTEXT DEFAULT NULL COMMENT \'(DC2Type:array)\', CHANGE bcc_data bcc_data LONGTEXT DEFAULT NULL COMMENT \'(DC2Type:array)\'');
        $this->addSql('ALTER TABLE hg_logger_log_column CHANGE old_value old_value LONGBLOB DEFAULT NULL COMMENT \'(DC2Type:hg_utils_longblob)\', CHANGE new_value new_value LONGBLOB DEFAULT NULL COMMENT \'(DC2Type:hg_utils_longblob)\'');
        $this->addSql('ALTER TABLE hg_media_media CHANGE metadata metadata LONGTEXT NOT NULL COMMENT \'(DC2Type:array)\'');
        $this->addSql('DROP INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 ON messenger_messages');
        $this->addSql('ALTER TABLE messenger_messages CHANGE created_at created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', CHANGE available_at available_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', CHANGE delivered_at delivered_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\'');
        $this->addSql('CREATE INDEX IDX_75EA56E016BA31DB ON messenger_messages (delivered_at)');
        $this->addSql('CREATE INDEX IDX_75EA56E0E3BD61CE ON messenger_messages (available_at)');
        $this->addSql('CREATE INDEX IDX_75EA56E0FB7336F0 ON messenger_messages (queue_name)');
        $this->addSql('ALTER TABLE rememberme_token CHANGE lastUsed lastUsed DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', CHANGE class class VARCHAR(100) NOT NULL');
    }
}
