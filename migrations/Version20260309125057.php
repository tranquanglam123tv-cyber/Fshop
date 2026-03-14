<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260309125057 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE nguoi_dung ALTER COLUMN dia_chi NVARCHAR(MAX) COLLATE Vietnamese_CI_AS');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_USERNAME ON nguoi_dung (username) WHERE username IS NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_EMAIL ON nguoi_dung (email) WHERE email IS NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA db_accessadmin');
        $this->addSql('CREATE SCHEMA db_backupoperator');
        $this->addSql('CREATE SCHEMA db_datareader');
        $this->addSql('CREATE SCHEMA db_datawriter');
        $this->addSql('CREATE SCHEMA db_ddladmin');
        $this->addSql('CREATE SCHEMA db_denydatareader');
        $this->addSql('CREATE SCHEMA db_denydatawriter');
        $this->addSql('CREATE SCHEMA db_owner');
        $this->addSql('CREATE SCHEMA db_securityadmin');
        $this->addSql('DROP INDEX UNIQ_USERNAME ON nguoi_dung');
        $this->addSql('DROP INDEX UNIQ_EMAIL ON nguoi_dung');
        $this->addSql('ALTER TABLE nguoi_dung ALTER COLUMN dia_chi NVARCHAR(-1) COLLATE Vietnamese_CI_AS');
    }
}
