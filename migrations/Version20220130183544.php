<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20220130183544 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Adds source to interactions so you can distinguish web interactions from app interactions. Also fixes some relationship constraints.';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE interactions ADD source VARCHAR(255) DEFAULT NULL, CHANGE interactionId interactionId INT AUTO_INCREMENT NOT NULL, CHANGE participantId participantId INT NOT NULL, CHANGE elementId elementId INT DEFAULT NULL');
        $this->addSql('CREATE INDEX IDX_538B74BDA3040FAD ON interactions (participantId)');
        $this->addSql('CREATE INDEX IDX_538B74BDA8EAF3FB ON interactions (elementId)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP INDEX IDX_538B74BDA3040FAD ON interactions');
        $this->addSql('DROP INDEX IDX_538B74BDA8EAF3FB ON interactions');
        $this->addSql('ALTER TABLE interactions DROP source, CHANGE interactionId interactionId INT UNSIGNED AUTO_INCREMENT NOT NULL, CHANGE participantId participantId INT UNSIGNED NOT NULL, CHANGE elementId elementId INT UNSIGNED NOT NULL');
    }
}
