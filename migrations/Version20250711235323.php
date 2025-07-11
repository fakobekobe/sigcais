<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250711235323 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Création des tables versement et user';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            CREATE TABLE user (id INT AUTO_INCREMENT NOT NULL, email VARCHAR(180) NOT NULL, roles JSON NOT NULL COMMENT '(DC2Type:json)', password VARCHAR(255) NOT NULL, nom VARCHAR(255) NOT NULL, actif TINYINT(1) NOT NULL, UNIQUE INDEX UNIQ_IDENTIFIER_EMAIL (email), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            CREATE TABLE versement (id INT AUTO_INCREMENT NOT NULL, inscrire_id INT NOT NULL, user_id INT NOT NULL, montant INT NOT NULL, date_versement DATETIME NOT NULL, date_suppression DATETIME DEFAULT NULL, supprimer TINYINT(1) NOT NULL, INDEX IDX_716E93675A9C42F6 (inscrire_id), INDEX IDX_716E9367A76ED395 (user_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE versement ADD CONSTRAINT FK_716E93675A9C42F6 FOREIGN KEY (inscrire_id) REFERENCES inscrire (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE versement ADD CONSTRAINT FK_716E9367A76ED395 FOREIGN KEY (user_id) REFERENCES user (id)
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE versement DROP FOREIGN KEY FK_716E93675A9C42F6
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE versement DROP FOREIGN KEY FK_716E9367A76ED395
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE user
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE versement
        SQL);
    }
}
