<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261221125906 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'The scheduled jobs: the runs, the switches set in the admin and the notices already sent (hgabka/cron-bundle)';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE hg_cron_job_alert (job VARCHAR(191) NOT NULL, kind VARCHAR(12) NOT NULL, alerted_at DATETIME NOT NULL, PRIMARY KEY (job)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE hg_cron_job_setting (job VARCHAR(191) NOT NULL, enabled TINYINT NOT NULL, PRIMARY KEY (job)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE hg_cron_run (id INT AUTO_INCREMENT NOT NULL, job VARCHAR(191) NOT NULL, command_line VARCHAR(500) NOT NULL, started_by VARCHAR(12) NOT NULL, started_at DATETIME NOT NULL, pid INT DEFAULT NULL, status VARCHAR(12) NOT NULL, finished_at DATETIME DEFAULT NULL, exit_code SMALLINT DEFAULT NULL, output LONGTEXT DEFAULT NULL, INDEX idx_hg_cron_run_job_started (job, started_at), INDEX idx_hg_cron_run_started (started_at), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE hg_cron_job_alert');
        $this->addSql('DROP TABLE hg_cron_job_setting');
        $this->addSql('DROP TABLE hg_cron_run');
    }
}
