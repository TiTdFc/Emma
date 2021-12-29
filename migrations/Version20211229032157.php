<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20211229032157 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Adds new fields to user: studyId, alternateEmail, alt1Email, alt2Email';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE user ADD studyId VARCHAR(255) DEFAULT NULL, ADD alternateEmail LONGTEXT DEFAULT NULL, ADD alt1Email LONGTEXT DEFAULT NULL, ADD alt2Email LONGTEXT DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE user DROP studyId, DROP alternateEmail, DROP alt1Email, DROP alt2Email');
    }
}
