<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260227165706 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE [user]');
        $this->addSql('ALTER TABLE gio_hang ADD ma_giam_gia_id INT');
        $this->addSql('ALTER TABLE gio_hang ADD CONSTRAINT FK_7DEC56416D29F35B FOREIGN KEY (ma_giam_gia_id) REFERENCES ma_giam_gia (id)');
        $this->addSql('CREATE INDEX IDX_7DEC56416D29F35B ON gio_hang (ma_giam_gia_id)');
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
        $this->addSql('CREATE TABLE [user] (id INT IDENTITY NOT NULL, email NVARCHAR(180) COLLATE SQL_Latin1_General_CP1_CI_AS NOT NULL, roles VARCHAR(MAX) COLLATE SQL_Latin1_General_CP1_CI_AS NOT NULL, password NVARCHAR(255) COLLATE SQL_Latin1_General_CP1_CI_AS NOT NULL, PRIMARY KEY (id))');
        $this->addSql('ALTER TABLE gio_hang DROP CONSTRAINT FK_7DEC56416D29F35B');
        $this->addSql('DROP INDEX IDX_7DEC56416D29F35B ON gio_hang');
        $this->addSql('ALTER TABLE gio_hang DROP COLUMN ma_giam_gia_id');
    }
}
