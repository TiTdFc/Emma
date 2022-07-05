<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20220705213733 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE training_entries CHANGE participantId participantId INT DEFAULT NULL, ADD isStatic TINYINT(1), ADD templateId INT DEFAULT NULL, ADD folderSetId INT DEFAULT NULL');
        $this->addSql('UPDATE training_entries SET isStatic = false WHERE isStatic is null');
        $this->addSql('UPDATE training_entries SET folderSetId = 1 WHERE folderSetId is null');
        $this->addSql('ALTER TABLE training_entries CHANGE isStatic TINYINT(1) NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE training_entries CHANGE participantId participantId INT NOT NULL, DROP isStatic, DROP templateId, DROP folderSetId');
    }
}
