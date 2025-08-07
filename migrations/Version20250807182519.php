<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250807182519 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Création de la table droit_groupe_page';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            CREATE TABLE droit_groupe_page (id INT AUTO_INCREMENT NOT NULL, droit_id INT NOT NULL, groupe_id INT NOT NULL, page_id INT NOT NULL, INDEX IDX_463E4A055AA93370 (droit_id), INDEX IDX_463E4A057A45358C (groupe_id), INDEX IDX_463E4A05C4663E4 (page_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE droit_groupe_page ADD CONSTRAINT FK_463E4A055AA93370 FOREIGN KEY (droit_id) REFERENCES droit (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE droit_groupe_page ADD CONSTRAINT FK_463E4A057A45358C FOREIGN KEY (groupe_id) REFERENCES groupe (id)
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE droit_groupe_page ADD CONSTRAINT FK_463E4A05C4663E4 FOREIGN KEY (page_id) REFERENCES page (id)
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE droit_groupe_page DROP FOREIGN KEY FK_463E4A055AA93370
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE droit_groupe_page DROP FOREIGN KEY FK_463E4A057A45358C
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE droit_groupe_page DROP FOREIGN KEY FK_463E4A05C4663E4
        SQL);
        $this->addSql(<<<'SQL'
            DROP TABLE droit_groupe_page
        SQL);
    }
}
