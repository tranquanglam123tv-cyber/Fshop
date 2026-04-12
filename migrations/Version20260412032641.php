<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260412032641 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE nguoi_dung ALTER COLUMN dia_chi NVARCHAR(MAX) COLLATE Vietnamese_CI_AS');
        $this->addSql('ALTER TABLE san_pham ALTER COLUMN ten_sp NVARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE san_pham ALTER COLUMN don_vi_tinh NVARCHAR(50) NOT NULL');
        $this->addSql('ALTER TABLE san_pham ALTER COLUMN xuat_xu NVARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE san_pham ALTER COLUMN giong_loai NVARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE san_pham ALTER COLUMN bao_quan NVARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE san_pham ALTER COLUMN mo_ta VARCHAR(MAX) NOT NULL');
        $this->addSql('ALTER TABLE tin_tuc ALTER COLUMN tieu_de NVARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE tin_tuc ALTER COLUMN noi_dung VARCHAR(MAX) NOT NULL');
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
        $this->addSql('ALTER TABLE nguoi_dung ALTER COLUMN dia_chi NVARCHAR(-1) COLLATE Vietnamese_CI_AS');
        $this->addSql('ALTER TABLE san_pham ALTER COLUMN ten_sp NVARCHAR(255)');
        $this->addSql('ALTER TABLE san_pham ALTER COLUMN don_vi_tinh NVARCHAR(50)');
        $this->addSql('ALTER TABLE san_pham ALTER COLUMN xuat_xu NVARCHAR(255)');
        $this->addSql('ALTER TABLE san_pham ALTER COLUMN giong_loai NVARCHAR(255)');
        $this->addSql('ALTER TABLE san_pham ALTER COLUMN bao_quan NVARCHAR(255)');
        $this->addSql('ALTER TABLE san_pham ALTER COLUMN mo_ta NVARCHAR(-1)');
        $this->addSql('ALTER TABLE tin_tuc ALTER COLUMN tieu_de NVARCHAR(255)');
        $this->addSql('ALTER TABLE tin_tuc ALTER COLUMN noi_dung NVARCHAR(-1)');
    }
}
