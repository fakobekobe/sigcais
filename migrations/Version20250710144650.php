<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250710144650 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Création de la table inscrire';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            CREATE TABLE inscrire (id INT AUTO_INCREMENT NOT NULL, anneescolaire_id INT NOT NULL, classe_id INT NOT NULL, eleve_id INT NOT NULL, date_inscription DATETIME NOT NULL, INDEX IDX_84CA37A87DEA6356 (anneescolaire_id), INDEX IDX_84CA37A88F5EA509 (classe_id), INDEX IDX_84CA37A8A6CC7B2 (eleve_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE inscrire ADD CONSTRAINT FK_84CA37A87DEA6356 FOREIGN KEY (anneescolaire_id) REFERENCES anneescolaire (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE inscrire ADD CONSTRAINT FK_84CA37A88F5EA509 FOREIGN KEY (classe_id) REFERENCES classe (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE inscrire ADD CONSTRAINT FK_84CA37A8A6CC7B2 FOREIGN KEY (eleve_id) REFERENCES eleve (id)
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE inscrire DROP FOREIGN KEY FK_84CA37A87DEA6356
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE inscrire DROP FOREIGN KEY FK_84CA37A88F5EA509
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE inscrire DROP FOREIGN KEY FK_84CA37A8A6CC7B2
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE inscrire
        SQL);
    }
}
