<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250701085116 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Création de la table operation';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            CREATE TABLE operation (id INT AUTO_INCREMENT NOT NULL, type_id INT NOT NULL, contenu LONGTEXT NOT NULL, montant INT NOT NULL, date_enre DATETIME NOT NULL COMMENT '(DC2Type:datetime_immutable)', INDEX IDX_1981A66DC54C8C93 (type_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE operation ADD CONSTRAINT FK_1981A66DC54C8C93 FOREIGN KEY (type_id) REFERENCES type_operation (id)
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE operation DROP FOREIGN KEY FK_1981A66DC54C8C93
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE operation
        SQL);
    }
}
