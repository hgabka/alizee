<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240425201529 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE app_content_pages (id INT AUTO_INCREMENT NOT NULL, title VARCHAR(255) NOT NULL, page_title VARCHAR(255) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE app_folder_pages (id INT AUTO_INCREMENT NOT NULL, remote_url VARCHAR(255) DEFAULT NULL, only_structure TINYINT(1) DEFAULT NULL, title VARCHAR(255) NOT NULL, page_title VARCHAR(255) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE app_home_pages (id INT AUTO_INCREMENT NOT NULL, title VARCHAR(255) NOT NULL, page_title VARCHAR(255) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE backend_user (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) DEFAULT NULL, email VARCHAR(255) NOT NULL, confirmation_token VARCHAR(255) DEFAULT NULL, username VARCHAR(255) NOT NULL, password VARCHAR(255) DEFAULT NULL, salt VARCHAR(255) DEFAULT NULL, enabled TINYINT(1) DEFAULT NULL, roles JSON NOT NULL, UNIQUE INDEX UNIQ_C73586EE7927C74 (email), UNIQUE INDEX UNIQ_C73586EC05FB297 (confirmation_token), UNIQUE INDEX UNIQ_C73586EF85E0677 (username), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_email_attachment (id INT AUTO_INCREMENT NOT NULL, media_id INT DEFAULT NULL, template_id INT DEFAULT NULL, message_id INT DEFAULT NULL, content_type VARCHAR(255) DEFAULT NULL, type VARCHAR(255) NOT NULL, owner_id INT DEFAULT NULL, locale VARCHAR(2) DEFAULT NULL, filename VARCHAR(512) DEFAULT NULL, content LONGBLOB DEFAULT NULL COMMENT \'(DC2Type:hg_utils_longblob)\', created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, INDEX IDX_B02238FEA9FDD75 (media_id), INDEX IDX_B02238F5DA0FB8 (template_id), INDEX IDX_B02238F537A1329 (message_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_email_email_campaign (id INT AUTO_INCREMENT NOT NULL, message_list_id INT DEFAULT NULL, name VARCHAR(255) DEFAULT NULL, from_name VARCHAR(255) DEFAULT NULL, from_email VARCHAR(255) DEFAULT NULL, is_active TINYINT(1) NOT NULL, INDEX IDX_6277A76DAD262C87 (message_list_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_email_email_campaign_message (id INT AUTO_INCREMENT NOT NULL, email_campaign_id INT DEFAULT NULL, email_template_id INT DEFAULT NULL, send_after INT NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, INDEX IDX_FEC290DCE0F98BC3 (email_campaign_id), INDEX IDX_FEC290DC131A730F (email_template_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_email_email_layout (id INT AUTO_INCREMENT NOT NULL, styles LONGTEXT NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_email_email_layout_translation (id INT AUTO_INCREMENT NOT NULL, translatable_id INT NOT NULL, name VARCHAR(255) NOT NULL, content_html LONGTEXT NOT NULL, locale VARCHAR(255) NOT NULL, INDEX IDX_6A353BE12C2AC5D3 (translatable_id), UNIQUE INDEX hg_email_email_layout_translation_uniq_trans (translatable_id, locale), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_email_email_log (id INT AUTO_INCREMENT NOT NULL, subject VARCHAR(255) DEFAULT NULL, mail_from VARCHAR(255) DEFAULT NULL, mail_to VARCHAR(255) DEFAULT NULL, mail_cc VARCHAR(255) DEFAULT NULL, mail_bcc VARCHAR(255) DEFAULT NULL, content_text LONGTEXT DEFAULT NULL, content_html LONGTEXT DEFAULT NULL, attachment LONGTEXT DEFAULT NULL, mime VARCHAR(255) DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_email_email_queue (id INT AUTO_INCREMENT NOT NULL, email_campaign_id INT DEFAULT NULL, mail_from LONGTEXT DEFAULT NULL, mail_to LONGTEXT DEFAULT NULL, mail_cc LONGTEXT DEFAULT NULL, mail_bcc LONGTEXT DEFAULT NULL, mail_return_path LONGTEXT DEFAULT NULL, subject VARCHAR(255) DEFAULT NULL, message_embeds LONGTEXT DEFAULT NULL COMMENT \'(DC2Type:array)\', mail_headers LONGTEXT DEFAULT NULL COMMENT \'(DC2Type:array)\', content_text LONGTEXT DEFAULT NULL, content_html LONGTEXT DEFAULT NULL, send_at DATETIME DEFAULT NULL, retries INT NOT NULL, status VARCHAR(20) NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, INDEX IDX_C37697A3E0F98BC3 (email_campaign_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_email_email_template (id INT AUTO_INCREMENT NOT NULL, email_layout_id INT DEFAULT NULL, type LONGTEXT DEFAULT NULL, to_data LONGTEXT DEFAULT NULL COMMENT \'(DC2Type:array)\', cc_data LONGTEXT DEFAULT NULL COMMENT \'(DC2Type:array)\', bcc_data LONGTEXT DEFAULT NULL COMMENT \'(DC2Type:array)\', created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, INDEX IDX_EA02AA3383293531 (email_layout_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_email_email_template_translation (id INT AUTO_INCREMENT NOT NULL, translatable_id INT NOT NULL, from_name LONGTEXT DEFAULT NULL, from_email LONGTEXT DEFAULT NULL, comment LONGTEXT NOT NULL, subject VARCHAR(255) DEFAULT NULL, content_text LONGTEXT DEFAULT NULL, content_html LONGTEXT DEFAULT NULL, locale VARCHAR(255) NOT NULL, INDEX IDX_315C2AE12C2AC5D3 (translatable_id), UNIQUE INDEX hg_email_email_template_translation_uniq_trans (translatable_id, locale), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_email_message (id INT AUTO_INCREMENT NOT NULL, email_layout_id INT DEFAULT NULL, to_data LONGTEXT DEFAULT NULL COMMENT \'(DC2Type:array)\', cc_data LONGTEXT DEFAULT NULL COMMENT \'(DC2Type:array)\', bcc_data LONGTEXT DEFAULT NULL COMMENT \'(DC2Type:array)\', send_at DATETIME DEFAULT NULL, sent_at DATETIME DEFAULT NULL, status VARCHAR(20) NOT NULL, sent_mail INT NOT NULL, sent_success INT NOT NULL, sent_fail INT NOT NULL, is_simple TINYINT(1) NOT NULL, locale VARCHAR(2) DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, INDEX IDX_A40723D83293531 (email_layout_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_email_message_list (id INT AUTO_INCREMENT NOT NULL, is_default TINYINT(1) NOT NULL, is_public TINYINT(1) NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_email_message_list_subscription (id INT AUTO_INCREMENT NOT NULL, message_list_id INT DEFAULT NULL, subscriber_id INT DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, INDEX IDX_6C31C9B3AD262C87 (message_list_id), INDEX IDX_6C31C9B37808B1AD (subscriber_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_email_message_list_translation (id INT AUTO_INCREMENT NOT NULL, translatable_id INT NOT NULL, name VARCHAR(255) NOT NULL, locale VARCHAR(255) NOT NULL, INDEX IDX_F951BC592C2AC5D3 (translatable_id), UNIQUE INDEX hg_email_message_list_translation_uniq_trans (translatable_id, locale), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_email_message_queue (id INT AUTO_INCREMENT NOT NULL, message_id INT DEFAULT NULL, to_name VARCHAR(255) DEFAULT NULL, to_email VARCHAR(255) DEFAULT NULL, locale VARCHAR(2) DEFAULT NULL, parameters LONGTEXT DEFAULT NULL, retries INT NOT NULL, status VARCHAR(20) NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, INDEX IDX_58B0E9C8537A1329 (message_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_email_message_send_list (id INT AUTO_INCREMENT NOT NULL, message_list_id INT DEFAULT NULL, message_id INT DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, INDEX IDX_A3269EEEAD262C87 (message_list_id), INDEX IDX_A3269EEE537A1329 (message_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_email_message_subscriber (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) DEFAULT NULL, email VARCHAR(255) NOT NULL, locale VARCHAR(2) DEFAULT NULL, token VARCHAR(255) DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, UNIQUE INDEX UNIQ_905BE760E7927C74 (email), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_email_message_translation (id INT AUTO_INCREMENT NOT NULL, translatable_id INT NOT NULL, name VARCHAR(255) NOT NULL, from_name VARCHAR(255) DEFAULT NULL, from_email VARCHAR(255) DEFAULT NULL, subject VARCHAR(255) DEFAULT NULL, content_text LONGTEXT DEFAULT NULL, content_html LONGTEXT DEFAULT NULL, locale VARCHAR(255) NOT NULL, INDEX IDX_CD88A6772C2AC5D3 (translatable_id), UNIQUE INDEX hg_email_message_translation_uniq_trans (translatable_id, locale), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_logger_log_action (id INT AUTO_INCREMENT NOT NULL, ident VARCHAR(255) DEFAULT NULL, user_id INT DEFAULT NULL, original_user_id INT DEFAULT NULL, username VARCHAR(255) DEFAULT NULL, original_username VARCHAR(255) DEFAULT NULL, session_id VARCHAR(255) DEFAULT NULL, time DATETIME DEFAULT NULL, end_time DATETIME DEFAULT NULL, controller VARCHAR(255) DEFAULT NULL, description LONGTEXT DEFAULT NULL, request_uri LONGTEXT DEFAULT NULL, success TINYINT(1) DEFAULT NULL, client_ip VARCHAR(255) DEFAULT NULL, user_agent LONGTEXT DEFAULT NULL, log_type VARCHAR(255) DEFAULT NULL, method VARCHAR(255) DEFAULT NULL, post LONGTEXT DEFAULT NULL, request_attributes LONGTEXT DEFAULT NULL, table_name VARCHAR(255) DEFAULT NULL, entity_class VARCHAR(255) DEFAULT NULL, foreign_id VARCHAR(255) DEFAULT NULL, extra_parameters LONGTEXT DEFAULT NULL, priority VARCHAR(10) DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, INDEX user_action_idx (user_id), INDEX foreign_id_action_idx (foreign_id), INDEX table_name_action_idx (table_name), INDEX log_type_action_idx (log_type), INDEX original_user_action_idx (original_user_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_logger_log_column (id INT AUTO_INCREMENT NOT NULL, ident VARCHAR(255) DEFAULT NULL, user_id INT DEFAULT NULL, original_user_id INT DEFAULT NULL, username VARCHAR(255) DEFAULT NULL, original_username VARCHAR(255) DEFAULT NULL, table_name VARCHAR(255) DEFAULT NULL, entity_class VARCHAR(255) DEFAULT NULL, column_name VARCHAR(255) DEFAULT NULL, field_name VARCHAR(255) DEFAULT NULL, foreign_id VARCHAR(255) DEFAULT NULL, old_value LONGBLOB DEFAULT NULL COMMENT \'(DC2Type:hg_utils_longblob)\', new_value LONGBLOB DEFAULT NULL COMMENT \'(DC2Type:hg_utils_longblob)\', mod_type VARCHAR(255) DEFAULT NULL, entity_data LONGTEXT DEFAULT NULL, session_id VARCHAR(255) DEFAULT NULL, controller VARCHAR(255) DEFAULT NULL, request_uri LONGTEXT DEFAULT NULL, client_ip VARCHAR(255) DEFAULT NULL, user_agent LONGTEXT DEFAULT NULL, post LONGTEXT DEFAULT NULL, request_attributes LONGTEXT DEFAULT NULL, method VARCHAR(255) DEFAULT NULL, note LONGTEXT DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, INDEX user_column_idx (user_id), INDEX original_user_column_idx (original_user_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_logger_notify (id INT AUTO_INCREMENT NOT NULL, controller VARCHAR(255) DEFAULT NULL, exception_class VARCHAR(255) DEFAULT NULL, message LONGTEXT DEFAULT NULL, code INT DEFAULT NULL, file VARCHAR(255) DEFAULT NULL, line INT DEFAULT NULL, traces LONGTEXT DEFAULT NULL, server_name VARCHAR(255) DEFAULT NULL, redirect_url LONGTEXT DEFAULT NULL, request_uri LONGTEXT DEFAULT NULL, post LONGTEXT DEFAULT NULL, request LONGTEXT DEFAULT NULL, params LONGTEXT DEFAULT NULL, call_number INT DEFAULT NULL, hash VARCHAR(255) DEFAULT NULL, send_again TINYINT(1) DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_logger_notify_call (id INT AUTO_INCREMENT NOT NULL, notify_id INT DEFAULT NULL, `server` LONGTEXT DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, INDEX IDX_C8C6F2AED5FA27FC (notify_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_media_folder_translation (id INT AUTO_INCREMENT NOT NULL, translatable_id INT NOT NULL, name VARCHAR(255) DEFAULT NULL, locale VARCHAR(255) NOT NULL, INDEX IDX_F3DAA69A2C2AC5D3 (translatable_id), UNIQUE INDEX hg_media_folder_translation_uniq_trans (translatable_id, locale), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_media_folders (id INT AUTO_INCREMENT NOT NULL, parent_id INT DEFAULT NULL, rel VARCHAR(255) DEFAULT NULL, internal_name VARCHAR(255) DEFAULT NULL, lft INT DEFAULT NULL, lvl INT DEFAULT NULL, rgt INT DEFAULT NULL, deleted TINYINT(1) NOT NULL, internal TINYINT(1) NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, INDEX IDX_9EDD7FCB727ACA70 (parent_id), INDEX idx_folder_internal_name (internal_name), INDEX idx_folder_deleted (deleted), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_media_media (id INT AUTO_INCREMENT NOT NULL, folder_id INT DEFAULT NULL, uuid VARCHAR(255) NOT NULL, location VARCHAR(255) DEFAULT NULL, content_type VARCHAR(255) NOT NULL, metadata LONGTEXT NOT NULL COMMENT \'(DC2Type:array)\', filesize INT DEFAULT NULL, url VARCHAR(255) DEFAULT NULL, original_filename VARCHAR(255) DEFAULT NULL, deleted TINYINT(1) NOT NULL, removed_from_file_system TINYINT(1) NOT NULL, protected TINYINT(1) NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, UNIQUE INDEX UNIQ_4DE225F2D17F50A6 (uuid), INDEX IDX_4DE225F2162CB942 (folder_id), INDEX idx_media_deleted (deleted), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_media_media_translation (id INT AUTO_INCREMENT NOT NULL, translatable_id INT NOT NULL, name VARCHAR(255) DEFAULT NULL, description VARCHAR(255) DEFAULT NULL, copyright VARCHAR(255) DEFAULT NULL, locale VARCHAR(255) NOT NULL, INDEX IDX_A9639D932C2AC5D3 (translatable_id), UNIQUE INDEX hg_media_media_translation_uniq_trans (translatable_id, locale), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_node_link_pages (id INT AUTO_INCREMENT NOT NULL, opens_in_new_window TINYINT(1) NOT NULL, remote_url VARCHAR(255) DEFAULT NULL, title VARCHAR(255) NOT NULL, page_title VARCHAR(255) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_node_node_translations (id INT AUTO_INCREMENT NOT NULL, node_id INT DEFAULT NULL, public_node_version_id INT DEFAULT NULL, lang VARCHAR(255) NOT NULL, online TINYINT(1) NOT NULL, title VARCHAR(255) NOT NULL, slug VARCHAR(255) DEFAULT NULL, url VARCHAR(255) DEFAULT NULL, weight SMALLINT DEFAULT NULL, created DATETIME DEFAULT NULL, updated DATETIME DEFAULT NULL, INDEX IDX_7342EB4D460D9FD7 (node_id), INDEX IDX_7342EB4DB9A563EE (public_node_version_id), INDEX idx__node_translation_lang_url (lang, url), UNIQUE INDEX ix_hg_node_translations_node_lang (node_id, lang), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_node_node_version_lock (id INT AUTO_INCREMENT NOT NULL, node_translation_id INT DEFAULT NULL, owner VARCHAR(255) NOT NULL, public_version TINYINT(1) NOT NULL, created_at DATETIME NOT NULL, INDEX IDX_836AB6C0E0B87CE0 (node_translation_id), INDEX nt_owner_public_idx (owner, node_translation_id, public_version), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_node_node_versions (id INT AUTO_INCREMENT NOT NULL, node_translation_id INT DEFAULT NULL, origin_id INT DEFAULT NULL, type VARCHAR(255) NOT NULL, owner VARCHAR(255) NOT NULL, created DATETIME NOT NULL, updated DATETIME NOT NULL, ref_id INT NOT NULL, ref_entity_name VARCHAR(255) NOT NULL, INDEX IDX_DA9856B2E0B87CE0 (node_translation_id), INDEX IDX_DA9856B256A273CC (origin_id), INDEX idx_node_version_lookup (ref_id, ref_entity_name), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_node_nodes (id INT AUTO_INCREMENT NOT NULL, parent_id INT DEFAULT NULL, lft INT DEFAULT NULL, lvl INT DEFAULT NULL, rgt INT DEFAULT NULL, deleted TINYINT(1) NOT NULL, hidden_from_nav TINYINT(1) NOT NULL, ref_entity_name VARCHAR(255) NOT NULL, internal_name VARCHAR(255) DEFAULT NULL, INDEX IDX_B141CA2727ACA70 (parent_id), INDEX idx_node_internal_name (internal_name), INDEX idx_node_ref_entity_name (ref_entity_name), INDEX idx_node_tree (deleted, hidden_from_nav, lft, rgt), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_node_queued_node_translation_actions (id INT AUTO_INCREMENT NOT NULL, node_translation_id INT DEFAULT NULL, user_id INT DEFAULT NULL, action VARCHAR(255) NOT NULL, `date` DATETIME NOT NULL, INDEX IDX_1F86E2C7E0B87CE0 (node_translation_id), INDEX IDX_1F86E2C7A76ED395 (user_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_page_part_header_page_parts (id INT AUTO_INCREMENT NOT NULL, niv INT DEFAULT NULL, title VARCHAR(255) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_page_part_image_page_parts (id INT AUTO_INCREMENT NOT NULL, media_id INT DEFAULT NULL, caption VARCHAR(255) DEFAULT NULL, alt_text VARCHAR(255) DEFAULT NULL, link VARCHAR(255) DEFAULT NULL, open_in_new_window TINYINT(1) DEFAULT NULL, INDEX IDX_9C51EEB7EA9FDD75 (media_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_page_part_line_page_parts (id INT AUTO_INCREMENT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_page_part_link_page_parts (id INT AUTO_INCREMENT NOT NULL, url VARCHAR(255) DEFAULT NULL, openinnewwindow TINYINT(1) DEFAULT NULL, `text` VARCHAR(255) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_page_part_page_part_refs (id INT AUTO_INCREMENT NOT NULL, page_id INT NOT NULL, page_entityname VARCHAR(255) NOT NULL, context VARCHAR(255) NOT NULL, sequencenumber INT NOT NULL, page_part_id INT NOT NULL, page_part_entityname VARCHAR(255) NOT NULL, created DATETIME NOT NULL, updated DATETIME NOT NULL, INDEX idx_page_part_search (page_id, page_entityname, context), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_page_part_page_template_configuration (id INT AUTO_INCREMENT NOT NULL, page_id INT NOT NULL, page_entity_name VARCHAR(255) NOT NULL, page_template VARCHAR(255) NOT NULL, INDEX idx_page_template_config_search (page_id, page_entity_name), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_page_part_raw_html_page_parts (id INT AUTO_INCREMENT NOT NULL, content LONGTEXT DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_page_part_text_page_parts (id INT AUTO_INCREMENT NOT NULL, content LONGTEXT DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_page_part_to_top_page_parts (id INT AUTO_INCREMENT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_page_part_toc_page_parts (id INT AUTO_INCREMENT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_seo_robots (id INT AUTO_INCREMENT NOT NULL, robots_txt LONGTEXT DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_seo_seo (id INT AUTO_INCREMENT NOT NULL, og_image_id INT DEFAULT NULL, twitter_image_id INT DEFAULT NULL, meta_title VARCHAR(255) DEFAULT NULL, meta_description LONGTEXT DEFAULT NULL, meta_author VARCHAR(255) DEFAULT NULL, meta_robots VARCHAR(255) DEFAULT NULL, og_type VARCHAR(255) DEFAULT NULL, og_title VARCHAR(255) DEFAULT NULL, og_description LONGTEXT DEFAULT NULL, extra_metadata LONGTEXT DEFAULT NULL, ref_id INT DEFAULT NULL, ref_entity_name VARCHAR(255) DEFAULT NULL, og_url VARCHAR(255) DEFAULT NULL, og_article_author VARCHAR(100) DEFAULT NULL, og_article_publisher VARCHAR(100) DEFAULT NULL, og_article_section VARCHAR(100) DEFAULT NULL, twitter_title VARCHAR(255) DEFAULT NULL, twitter_description LONGTEXT DEFAULT NULL, twitter_site VARCHAR(255) DEFAULT NULL, twitter_creator VARCHAR(255) DEFAULT NULL, INDEX IDX_B3BBFE06EFCB8B8 (og_image_id), INDEX IDX_B3BBFE02368A6F1 (twitter_image_id), INDEX idx_seo_lookup (ref_id, ref_entity_name), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_settings_redirect (id INT AUTO_INCREMENT NOT NULL, domain VARCHAR(255) DEFAULT NULL, origin VARCHAR(255) DEFAULT NULL, target VARCHAR(255) DEFAULT NULL, permanent TINYINT(1) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_settings_setting_category (id INT AUTO_INCREMENT NOT NULL, position INT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_settings_setting_category_translation (id INT AUTO_INCREMENT NOT NULL, translatable_id INT NOT NULL, name VARCHAR(255) DEFAULT NULL, locale VARCHAR(255) NOT NULL, INDEX IDX_C08318D92C2AC5D3 (translatable_id), UNIQUE INDEX hg_settings_setting_category_translation_uniq_trans (translatable_id, locale), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_settings_settings (id INT AUTO_INCREMENT NOT NULL, category_id INT DEFAULT NULL, name VARCHAR(255) NOT NULL, editable TINYINT(1) NOT NULL, visible TINYINT(1) NOT NULL, required TINYINT(1) NOT NULL, culture_aware TINYINT(1) NOT NULL, type VARCHAR(50) NOT NULL, general_value LONGTEXT DEFAULT NULL, INDEX IDX_F424413912469DE2 (category_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_settings_settings_translation (id INT AUTO_INCREMENT NOT NULL, translatable_id INT NOT NULL, description VARCHAR(255) DEFAULT NULL, value LONGTEXT DEFAULT NULL, locale VARCHAR(255) NOT NULL, INDEX IDX_F93E0C172C2AC5D3 (translatable_id), UNIQUE INDEX hg_settings_settings_translation_uniq_trans (translatable_id, locale), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_simple_content (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, css LONGTEXT DEFAULT NULL, css_files LONGTEXT DEFAULT NULL, width INT DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_simple_content_translation (id INT AUTO_INCREMENT NOT NULL, translatable_id INT NOT NULL, description LONGTEXT DEFAULT NULL, value LONGTEXT DEFAULT NULL, locale VARCHAR(255) NOT NULL, INDEX IDX_1EB3F4182C2AC5D3 (translatable_id), UNIQUE INDEX hg_simple_content_translation_uniq_trans (translatable_id, locale), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_utils_acl_changesets (id INT AUTO_INCREMENT NOT NULL, user_id INT DEFAULT NULL, ref_id INT NOT NULL, ref_entity_name VARCHAR(255) NOT NULL, changeset JSON NOT NULL, pid INT DEFAULT NULL, status INT NOT NULL, created DATETIME DEFAULT NULL, last_modified DATETIME DEFAULT NULL, INDEX IDX_8EF6430CA76ED395 (user_id), INDEX idx_acl_changeset_ref (ref_id, ref_entity_name), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE hg_utils_roles (id INT AUTO_INCREMENT NOT NULL, role VARCHAR(70) NOT NULL, name VARCHAR(70) NOT NULL, UNIQUE INDEX UNIQ_44701B557698A6A (role), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', available_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', delivered_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_75EA56E0FB7336F0 (queue_name), INDEX IDX_75EA56E0E3BD61CE (available_at), INDEX IDX_75EA56E016BA31DB (delivered_at), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE rememberme_token (series VARCHAR(88) NOT NULL, value VARCHAR(88) NOT NULL, lastUsed DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', class VARCHAR(100) NOT NULL, username VARCHAR(200) NOT NULL, PRIMARY KEY(series)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE acl_classes (id INT UNSIGNED AUTO_INCREMENT NOT NULL, class_type VARCHAR(200) NOT NULL, UNIQUE INDEX UNIQ_69DD750638A36066 (class_type), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE acl_security_identities (id INT UNSIGNED AUTO_INCREMENT NOT NULL, identifier VARCHAR(200) NOT NULL, username TINYINT(1) NOT NULL, UNIQUE INDEX UNIQ_8835EE78772E836AF85E0677 (identifier, username), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE acl_object_identities (id INT UNSIGNED AUTO_INCREMENT NOT NULL, parent_object_identity_id INT UNSIGNED DEFAULT NULL, class_id INT UNSIGNED NOT NULL, object_identifier VARCHAR(100) NOT NULL, entries_inheriting TINYINT(1) NOT NULL, UNIQUE INDEX UNIQ_9407E5494B12AD6EA000B10 (object_identifier, class_id), INDEX IDX_9407E54977FA751A (parent_object_identity_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE acl_object_identity_ancestors (object_identity_id INT UNSIGNED NOT NULL, ancestor_id INT UNSIGNED NOT NULL, INDEX IDX_825DE2993D9AB4A6 (object_identity_id), INDEX IDX_825DE299C671CEA1 (ancestor_id), PRIMARY KEY(object_identity_id, ancestor_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE acl_entries (id INT UNSIGNED AUTO_INCREMENT NOT NULL, class_id INT UNSIGNED NOT NULL, object_identity_id INT UNSIGNED DEFAULT NULL, security_identity_id INT UNSIGNED NOT NULL, field_name VARCHAR(50) DEFAULT NULL, ace_order SMALLINT UNSIGNED NOT NULL, mask INT NOT NULL, granting TINYINT(1) NOT NULL, granting_strategy VARCHAR(30) NOT NULL, audit_success TINYINT(1) NOT NULL, audit_failure TINYINT(1) NOT NULL, UNIQUE INDEX UNIQ_46C8B806EA000B103D9AB4A64DEF17BCE4289BF4 (class_id, object_identity_id, field_name, ace_order), INDEX IDX_46C8B806EA000B103D9AB4A6DF9183C9 (class_id, object_identity_id, security_identity_id), INDEX IDX_46C8B806EA000B10 (class_id), INDEX IDX_46C8B8063D9AB4A6 (object_identity_id), INDEX IDX_46C8B806DF9183C9 (security_identity_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE hg_email_attachment ADD CONSTRAINT FK_B02238FEA9FDD75 FOREIGN KEY (media_id) REFERENCES hg_media_media (id)');
        $this->addSql('ALTER TABLE hg_email_attachment ADD CONSTRAINT FK_B02238F5DA0FB8 FOREIGN KEY (template_id) REFERENCES hg_email_email_template_translation (id)');
        $this->addSql('ALTER TABLE hg_email_attachment ADD CONSTRAINT FK_B02238F537A1329 FOREIGN KEY (message_id) REFERENCES hg_email_message_translation (id)');
        $this->addSql('ALTER TABLE hg_email_email_campaign ADD CONSTRAINT FK_6277A76DAD262C87 FOREIGN KEY (message_list_id) REFERENCES hg_email_message_list (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE hg_email_email_campaign_message ADD CONSTRAINT FK_FEC290DCE0F98BC3 FOREIGN KEY (email_campaign_id) REFERENCES hg_email_email_campaign (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE hg_email_email_campaign_message ADD CONSTRAINT FK_FEC290DC131A730F FOREIGN KEY (email_template_id) REFERENCES hg_email_email_template (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE hg_email_email_layout_translation ADD CONSTRAINT FK_6A353BE12C2AC5D3 FOREIGN KEY (translatable_id) REFERENCES hg_email_email_layout (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE hg_email_email_queue ADD CONSTRAINT FK_C37697A3E0F98BC3 FOREIGN KEY (email_campaign_id) REFERENCES hg_email_email_campaign (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE hg_email_email_template ADD CONSTRAINT FK_EA02AA3383293531 FOREIGN KEY (email_layout_id) REFERENCES hg_email_email_layout (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE hg_email_email_template_translation ADD CONSTRAINT FK_315C2AE12C2AC5D3 FOREIGN KEY (translatable_id) REFERENCES hg_email_email_template (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE hg_email_message ADD CONSTRAINT FK_A40723D83293531 FOREIGN KEY (email_layout_id) REFERENCES hg_email_email_layout (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE hg_email_message_list_subscription ADD CONSTRAINT FK_6C31C9B3AD262C87 FOREIGN KEY (message_list_id) REFERENCES hg_email_message_list (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE hg_email_message_list_subscription ADD CONSTRAINT FK_6C31C9B37808B1AD FOREIGN KEY (subscriber_id) REFERENCES hg_email_message_subscriber (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE hg_email_message_list_translation ADD CONSTRAINT FK_F951BC592C2AC5D3 FOREIGN KEY (translatable_id) REFERENCES hg_email_message_list (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE hg_email_message_queue ADD CONSTRAINT FK_58B0E9C8537A1329 FOREIGN KEY (message_id) REFERENCES hg_email_message (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE hg_email_message_send_list ADD CONSTRAINT FK_A3269EEEAD262C87 FOREIGN KEY (message_list_id) REFERENCES hg_email_message_list (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE hg_email_message_send_list ADD CONSTRAINT FK_A3269EEE537A1329 FOREIGN KEY (message_id) REFERENCES hg_email_message (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE hg_email_message_translation ADD CONSTRAINT FK_CD88A6772C2AC5D3 FOREIGN KEY (translatable_id) REFERENCES hg_email_message (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE hg_logger_notify_call ADD CONSTRAINT FK_C8C6F2AED5FA27FC FOREIGN KEY (notify_id) REFERENCES hg_logger_notify (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE hg_media_folder_translation ADD CONSTRAINT FK_F3DAA69A2C2AC5D3 FOREIGN KEY (translatable_id) REFERENCES hg_media_folders (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE hg_media_folders ADD CONSTRAINT FK_9EDD7FCB727ACA70 FOREIGN KEY (parent_id) REFERENCES hg_media_folders (id)');
        $this->addSql('ALTER TABLE hg_media_media ADD CONSTRAINT FK_4DE225F2162CB942 FOREIGN KEY (folder_id) REFERENCES hg_media_folders (id)');
        $this->addSql('ALTER TABLE hg_media_media_translation ADD CONSTRAINT FK_A9639D932C2AC5D3 FOREIGN KEY (translatable_id) REFERENCES hg_media_media (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE hg_node_node_translations ADD CONSTRAINT FK_7342EB4D460D9FD7 FOREIGN KEY (node_id) REFERENCES hg_node_nodes (id)');
        $this->addSql('ALTER TABLE hg_node_node_translations ADD CONSTRAINT FK_7342EB4DB9A563EE FOREIGN KEY (public_node_version_id) REFERENCES hg_node_node_versions (id)');
        $this->addSql('ALTER TABLE hg_node_node_version_lock ADD CONSTRAINT FK_836AB6C0E0B87CE0 FOREIGN KEY (node_translation_id) REFERENCES hg_node_node_translations (id)');
        $this->addSql('ALTER TABLE hg_node_node_versions ADD CONSTRAINT FK_DA9856B2E0B87CE0 FOREIGN KEY (node_translation_id) REFERENCES hg_node_node_translations (id)');
        $this->addSql('ALTER TABLE hg_node_node_versions ADD CONSTRAINT FK_DA9856B256A273CC FOREIGN KEY (origin_id) REFERENCES hg_node_node_versions (id)');
        $this->addSql('ALTER TABLE hg_node_nodes ADD CONSTRAINT FK_B141CA2727ACA70 FOREIGN KEY (parent_id) REFERENCES hg_node_nodes (id)');
        $this->addSql('ALTER TABLE hg_node_queued_node_translation_actions ADD CONSTRAINT FK_1F86E2C7E0B87CE0 FOREIGN KEY (node_translation_id) REFERENCES hg_node_node_translations (id)');
        $this->addSql('ALTER TABLE hg_node_queued_node_translation_actions ADD CONSTRAINT FK_1F86E2C7A76ED395 FOREIGN KEY (user_id) REFERENCES backend_user (id)');
        $this->addSql('ALTER TABLE hg_page_part_image_page_parts ADD CONSTRAINT FK_9C51EEB7EA9FDD75 FOREIGN KEY (media_id) REFERENCES hg_media_media (id)');
        $this->addSql('ALTER TABLE hg_seo_seo ADD CONSTRAINT FK_B3BBFE06EFCB8B8 FOREIGN KEY (og_image_id) REFERENCES hg_media_media (id)');
        $this->addSql('ALTER TABLE hg_seo_seo ADD CONSTRAINT FK_B3BBFE02368A6F1 FOREIGN KEY (twitter_image_id) REFERENCES hg_media_media (id)');
        $this->addSql('ALTER TABLE hg_settings_setting_category_translation ADD CONSTRAINT FK_C08318D92C2AC5D3 FOREIGN KEY (translatable_id) REFERENCES hg_settings_setting_category (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE hg_settings_settings ADD CONSTRAINT FK_F424413912469DE2 FOREIGN KEY (category_id) REFERENCES hg_settings_setting_category (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE hg_settings_settings_translation ADD CONSTRAINT FK_F93E0C172C2AC5D3 FOREIGN KEY (translatable_id) REFERENCES hg_settings_settings (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE hg_simple_content_translation ADD CONSTRAINT FK_1EB3F4182C2AC5D3 FOREIGN KEY (translatable_id) REFERENCES hg_simple_content (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE hg_utils_acl_changesets ADD CONSTRAINT FK_8EF6430CA76ED395 FOREIGN KEY (user_id) REFERENCES backend_user (id)');
        $this->addSql('ALTER TABLE acl_object_identities ADD CONSTRAINT FK_9407E54977FA751A FOREIGN KEY (parent_object_identity_id) REFERENCES acl_object_identities (id)');
        $this->addSql('ALTER TABLE acl_object_identity_ancestors ADD CONSTRAINT FK_825DE2993D9AB4A6 FOREIGN KEY (object_identity_id) REFERENCES acl_object_identities (id) ON UPDATE CASCADE ON DELETE CASCADE');
        $this->addSql('ALTER TABLE acl_object_identity_ancestors ADD CONSTRAINT FK_825DE299C671CEA1 FOREIGN KEY (ancestor_id) REFERENCES acl_object_identities (id) ON UPDATE CASCADE ON DELETE CASCADE');
        $this->addSql('ALTER TABLE acl_entries ADD CONSTRAINT FK_46C8B806EA000B10 FOREIGN KEY (class_id) REFERENCES acl_classes (id) ON UPDATE CASCADE ON DELETE CASCADE');
        $this->addSql('ALTER TABLE acl_entries ADD CONSTRAINT FK_46C8B8063D9AB4A6 FOREIGN KEY (object_identity_id) REFERENCES acl_object_identities (id) ON UPDATE CASCADE ON DELETE CASCADE');
        $this->addSql('ALTER TABLE acl_entries ADD CONSTRAINT FK_46C8B806DF9183C9 FOREIGN KEY (security_identity_id) REFERENCES acl_security_identities (id) ON UPDATE CASCADE ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE hg_email_attachment DROP FOREIGN KEY FK_B02238FEA9FDD75');
        $this->addSql('ALTER TABLE hg_email_attachment DROP FOREIGN KEY FK_B02238F5DA0FB8');
        $this->addSql('ALTER TABLE hg_email_attachment DROP FOREIGN KEY FK_B02238F537A1329');
        $this->addSql('ALTER TABLE hg_email_email_campaign DROP FOREIGN KEY FK_6277A76DAD262C87');
        $this->addSql('ALTER TABLE hg_email_email_campaign_message DROP FOREIGN KEY FK_FEC290DCE0F98BC3');
        $this->addSql('ALTER TABLE hg_email_email_campaign_message DROP FOREIGN KEY FK_FEC290DC131A730F');
        $this->addSql('ALTER TABLE hg_email_email_layout_translation DROP FOREIGN KEY FK_6A353BE12C2AC5D3');
        $this->addSql('ALTER TABLE hg_email_email_queue DROP FOREIGN KEY FK_C37697A3E0F98BC3');
        $this->addSql('ALTER TABLE hg_email_email_template DROP FOREIGN KEY FK_EA02AA3383293531');
        $this->addSql('ALTER TABLE hg_email_email_template_translation DROP FOREIGN KEY FK_315C2AE12C2AC5D3');
        $this->addSql('ALTER TABLE hg_email_message DROP FOREIGN KEY FK_A40723D83293531');
        $this->addSql('ALTER TABLE hg_email_message_list_subscription DROP FOREIGN KEY FK_6C31C9B3AD262C87');
        $this->addSql('ALTER TABLE hg_email_message_list_subscription DROP FOREIGN KEY FK_6C31C9B37808B1AD');
        $this->addSql('ALTER TABLE hg_email_message_list_translation DROP FOREIGN KEY FK_F951BC592C2AC5D3');
        $this->addSql('ALTER TABLE hg_email_message_queue DROP FOREIGN KEY FK_58B0E9C8537A1329');
        $this->addSql('ALTER TABLE hg_email_message_send_list DROP FOREIGN KEY FK_A3269EEEAD262C87');
        $this->addSql('ALTER TABLE hg_email_message_send_list DROP FOREIGN KEY FK_A3269EEE537A1329');
        $this->addSql('ALTER TABLE hg_email_message_translation DROP FOREIGN KEY FK_CD88A6772C2AC5D3');
        $this->addSql('ALTER TABLE hg_logger_notify_call DROP FOREIGN KEY FK_C8C6F2AED5FA27FC');
        $this->addSql('ALTER TABLE hg_media_folder_translation DROP FOREIGN KEY FK_F3DAA69A2C2AC5D3');
        $this->addSql('ALTER TABLE hg_media_folders DROP FOREIGN KEY FK_9EDD7FCB727ACA70');
        $this->addSql('ALTER TABLE hg_media_media DROP FOREIGN KEY FK_4DE225F2162CB942');
        $this->addSql('ALTER TABLE hg_media_media_translation DROP FOREIGN KEY FK_A9639D932C2AC5D3');
        $this->addSql('ALTER TABLE hg_node_node_translations DROP FOREIGN KEY FK_7342EB4D460D9FD7');
        $this->addSql('ALTER TABLE hg_node_node_translations DROP FOREIGN KEY FK_7342EB4DB9A563EE');
        $this->addSql('ALTER TABLE hg_node_node_version_lock DROP FOREIGN KEY FK_836AB6C0E0B87CE0');
        $this->addSql('ALTER TABLE hg_node_node_versions DROP FOREIGN KEY FK_DA9856B2E0B87CE0');
        $this->addSql('ALTER TABLE hg_node_node_versions DROP FOREIGN KEY FK_DA9856B256A273CC');
        $this->addSql('ALTER TABLE hg_node_nodes DROP FOREIGN KEY FK_B141CA2727ACA70');
        $this->addSql('ALTER TABLE hg_node_queued_node_translation_actions DROP FOREIGN KEY FK_1F86E2C7E0B87CE0');
        $this->addSql('ALTER TABLE hg_node_queued_node_translation_actions DROP FOREIGN KEY FK_1F86E2C7A76ED395');
        $this->addSql('ALTER TABLE hg_page_part_image_page_parts DROP FOREIGN KEY FK_9C51EEB7EA9FDD75');
        $this->addSql('ALTER TABLE hg_seo_seo DROP FOREIGN KEY FK_B3BBFE06EFCB8B8');
        $this->addSql('ALTER TABLE hg_seo_seo DROP FOREIGN KEY FK_B3BBFE02368A6F1');
        $this->addSql('ALTER TABLE hg_settings_setting_category_translation DROP FOREIGN KEY FK_C08318D92C2AC5D3');
        $this->addSql('ALTER TABLE hg_settings_settings DROP FOREIGN KEY FK_F424413912469DE2');
        $this->addSql('ALTER TABLE hg_settings_settings_translation DROP FOREIGN KEY FK_F93E0C172C2AC5D3');
        $this->addSql('ALTER TABLE hg_simple_content_translation DROP FOREIGN KEY FK_1EB3F4182C2AC5D3');
        $this->addSql('ALTER TABLE hg_utils_acl_changesets DROP FOREIGN KEY FK_8EF6430CA76ED395');
        $this->addSql('ALTER TABLE acl_object_identities DROP FOREIGN KEY FK_9407E54977FA751A');
        $this->addSql('ALTER TABLE acl_object_identity_ancestors DROP FOREIGN KEY FK_825DE2993D9AB4A6');
        $this->addSql('ALTER TABLE acl_object_identity_ancestors DROP FOREIGN KEY FK_825DE299C671CEA1');
        $this->addSql('ALTER TABLE acl_entries DROP FOREIGN KEY FK_46C8B806EA000B10');
        $this->addSql('ALTER TABLE acl_entries DROP FOREIGN KEY FK_46C8B8063D9AB4A6');
        $this->addSql('ALTER TABLE acl_entries DROP FOREIGN KEY FK_46C8B806DF9183C9');
        $this->addSql('DROP TABLE app_content_pages');
        $this->addSql('DROP TABLE app_folder_pages');
        $this->addSql('DROP TABLE app_home_pages');
        $this->addSql('DROP TABLE backend_user');
        $this->addSql('DROP TABLE hg_email_attachment');
        $this->addSql('DROP TABLE hg_email_email_campaign');
        $this->addSql('DROP TABLE hg_email_email_campaign_message');
        $this->addSql('DROP TABLE hg_email_email_layout');
        $this->addSql('DROP TABLE hg_email_email_layout_translation');
        $this->addSql('DROP TABLE hg_email_email_log');
        $this->addSql('DROP TABLE hg_email_email_queue');
        $this->addSql('DROP TABLE hg_email_email_template');
        $this->addSql('DROP TABLE hg_email_email_template_translation');
        $this->addSql('DROP TABLE hg_email_message');
        $this->addSql('DROP TABLE hg_email_message_list');
        $this->addSql('DROP TABLE hg_email_message_list_subscription');
        $this->addSql('DROP TABLE hg_email_message_list_translation');
        $this->addSql('DROP TABLE hg_email_message_queue');
        $this->addSql('DROP TABLE hg_email_message_send_list');
        $this->addSql('DROP TABLE hg_email_message_subscriber');
        $this->addSql('DROP TABLE hg_email_message_translation');
        $this->addSql('DROP TABLE hg_logger_log_action');
        $this->addSql('DROP TABLE hg_logger_log_column');
        $this->addSql('DROP TABLE hg_logger_notify');
        $this->addSql('DROP TABLE hg_logger_notify_call');
        $this->addSql('DROP TABLE hg_media_folder_translation');
        $this->addSql('DROP TABLE hg_media_folders');
        $this->addSql('DROP TABLE hg_media_media');
        $this->addSql('DROP TABLE hg_media_media_translation');
        $this->addSql('DROP TABLE hg_node_link_pages');
        $this->addSql('DROP TABLE hg_node_node_translations');
        $this->addSql('DROP TABLE hg_node_node_version_lock');
        $this->addSql('DROP TABLE hg_node_node_versions');
        $this->addSql('DROP TABLE hg_node_nodes');
        $this->addSql('DROP TABLE hg_node_queued_node_translation_actions');
        $this->addSql('DROP TABLE hg_page_part_header_page_parts');
        $this->addSql('DROP TABLE hg_page_part_image_page_parts');
        $this->addSql('DROP TABLE hg_page_part_line_page_parts');
        $this->addSql('DROP TABLE hg_page_part_link_page_parts');
        $this->addSql('DROP TABLE hg_page_part_page_part_refs');
        $this->addSql('DROP TABLE hg_page_part_page_template_configuration');
        $this->addSql('DROP TABLE hg_page_part_raw_html_page_parts');
        $this->addSql('DROP TABLE hg_page_part_text_page_parts');
        $this->addSql('DROP TABLE hg_page_part_to_top_page_parts');
        $this->addSql('DROP TABLE hg_page_part_toc_page_parts');
        $this->addSql('DROP TABLE hg_seo_robots');
        $this->addSql('DROP TABLE hg_seo_seo');
        $this->addSql('DROP TABLE hg_settings_redirect');
        $this->addSql('DROP TABLE hg_settings_setting_category');
        $this->addSql('DROP TABLE hg_settings_setting_category_translation');
        $this->addSql('DROP TABLE hg_settings_settings');
        $this->addSql('DROP TABLE hg_settings_settings_translation');
        $this->addSql('DROP TABLE hg_simple_content');
        $this->addSql('DROP TABLE hg_simple_content_translation');
        $this->addSql('DROP TABLE hg_utils_acl_changesets');
        $this->addSql('DROP TABLE hg_utils_roles');
        $this->addSql('DROP TABLE messenger_messages');
        $this->addSql('DROP TABLE rememberme_token');
        $this->addSql('DROP TABLE acl_classes');
        $this->addSql('DROP TABLE acl_security_identities');
        $this->addSql('DROP TABLE acl_object_identities');
        $this->addSql('DROP TABLE acl_object_identity_ancestors');
        $this->addSql('DROP TABLE acl_entries');
    }
}
