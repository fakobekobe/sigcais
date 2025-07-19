<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250717091420 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Création de la table reduction';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            CREATE TABLE reduction (id INT AUTO_INCREMENT NOT NULL, inscrire_id INT NOT NULL, montant_reduction_id INT NOT NULL, INDEX IDX_B1E754685A9C42F6 (inscrire_id), INDEX IDX_B1E7546897DBBCD (montant_reduction_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE reduction ADD CONSTRAINT FK_B1E754685A9C42F6 FOREIGN KEY (inscrire_id) REFERENCES inscrire (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE reduction ADD CONSTRAINT FK_B1E7546897DBBCD FOREIGN KEY (montant_reduction_id) REFERENCES montant_reduction (id)
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE reduction DROP FOREIGN KEY FK_B1E754685A9C42F6
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE reduction DROP FOREIGN KEY FK_B1E7546897DBBCD
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE reduction
        SQL);
    }
}
