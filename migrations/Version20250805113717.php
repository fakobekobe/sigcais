<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250805113717 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Création de la table groupe_utilisateur';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            CREATE TABLE groupe_utilisateur (id INT AUTO_INCREMENT NOT NULL, groupe_id INT NOT NULL, user_id INT NOT NULL, INDEX IDX_92C1107D7A45358C (groupe_id), INDEX IDX_92C1107DA76ED395 (user_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE groupe_utilisateur ADD CONSTRAINT FK_92C1107D7A45358C FOREIGN KEY (groupe_id) REFERENCES groupe (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE groupe_utilisateur ADD CONSTRAINT FK_92C1107DA76ED395 FOREIGN KEY (user_id) REFERENCES user (id)
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE groupe_utilisateur DROP FOREIGN KEY FK_92C1107D7A45358C
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE groupe_utilisateur DROP FOREIGN KEY FK_92C1107DA76ED395
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE groupe_utilisateur
        SQL);
    }
}
