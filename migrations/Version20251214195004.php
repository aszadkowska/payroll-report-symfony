<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251214195004 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__departments AS SELECT id, name, bonus_type, fixed_amount_per_year, years_limit, currency FROM departments');
        $this->addSql('DROP TABLE departments');
        $this->addSql('CREATE TABLE departments (id VARCHAR(36) NOT NULL, name VARCHAR(255) NOT NULL, bonus_type VARCHAR(20) NOT NULL, fixed_amount_per_year INTEGER DEFAULT NULL, years_limit INTEGER DEFAULT NULL, currency VARCHAR(3) DEFAULT \'PLN\' NOT NULL, percentage_per_year_bps INTEGER DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('INSERT INTO departments (id, name, bonus_type, fixed_amount_per_year, years_limit, currency) SELECT id, name, bonus_type, fixed_amount_per_year, years_limit, currency FROM __temp__departments');
        $this->addSql('DROP TABLE __temp__departments');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_16AEB8D45E237E06 ON departments (name)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__departments AS SELECT id, name, bonus_type, fixed_amount_per_year, years_limit, currency FROM departments');
        $this->addSql('DROP TABLE departments');
        $this->addSql('CREATE TABLE departments (id VARCHAR(36) NOT NULL, name VARCHAR(255) NOT NULL, bonus_type VARCHAR(20) NOT NULL, fixed_amount_per_year INTEGER DEFAULT NULL, years_limit INTEGER DEFAULT NULL, currency VARCHAR(3) DEFAULT \'PLN\' NOT NULL, percentage_per_year DOUBLE PRECISION DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('INSERT INTO departments (id, name, bonus_type, fixed_amount_per_year, years_limit, currency) SELECT id, name, bonus_type, fixed_amount_per_year, years_limit, currency FROM __temp__departments');
        $this->addSql('DROP TABLE __temp__departments');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_16AEB8D45E237E06 ON departments (name)');
    }
}
