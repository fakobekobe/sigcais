<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250629232152 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Création de la table frais_scolaire';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            CREATE TABLE frais_scolaire (id INT AUTO_INCREMENT NOT NULL, anneescolaire_id INT NOT NULL, classe_id INT NOT NULL, montant INT NOT NULL, INDEX IDX_8E5B45D37DEA6356 (anneescolaire_id), INDEX IDX_8E5B45D38F5EA509 (classe_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE frais_scolaire ADD CONSTRAINT FK_8E5B45D37DEA6356 FOREIGN KEY (anneescolaire_id) REFERENCES anneescolaire (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE frais_scolaire ADD CONSTRAINT FK_8E5B45D38F5EA509 FOREIGN KEY (classe_id) REFERENCES classe (id)
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE frais_scolaire DROP FOREIGN KEY FK_8E5B45D37DEA6356
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE frais_scolaire DROP FOREIGN KEY FK_8E5B45D38F5EA509
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE frais_scolaire
        SQL);
    }
}
