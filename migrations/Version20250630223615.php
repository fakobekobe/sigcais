<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250630223615 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Création de la table type_operation';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            CREATE TABLE type_operation (id INT AUTO_INCREMENT NOT NULL, categorie_id INT NOT NULL, type VARCHAR(255) NOT NULL, INDEX IDX_AD47E77DBCF5E72D (categorie_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE type_operation ADD CONSTRAINT FK_AD47E77DBCF5E72D FOREIGN KEY (categorie_id) REFERENCES categorie_operation (id)
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE type_operation DROP FOREIGN KEY FK_AD47E77DBCF5E72D
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE type_operation
        SQL);
    }
}
