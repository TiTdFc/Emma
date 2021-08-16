<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20210816202448 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE user ADD token VARCHAR(255) DEFAULT NULL, ADD registered_local DATETIME NOT NULL, ADD registered_utcoffset VARCHAR(5) NOT NULL, ADD lastLogin_local DATETIME DEFAULT NULL, ADD lastLogin_utcoffset VARCHAR(5) DEFAULT NULL, ADD lastUpdated_local DATETIME NOT NULL, ADD lastUpdated_utcoffset VARCHAR(5) NOT NULL, ADD name LONGTEXT DEFAULT NULL, ADD participantType INT DEFAULT NULL, ADD email LONGTEXT DEFAULT NULL, ADD birthday DATETIME DEFAULT NULL, ADD medicalConditions LONGTEXT DEFAULT NULL, ADD medications LONGTEXT DEFAULT NULL, ADD allergies LONGTEXT DEFAULT NULL, ADD address LONGTEXT DEFAULT NULL, ADD homePhone LONGTEXT DEFAULT NULL, ADD cellPhone LONGTEXT DEFAULT NULL, ADD doctorName LONGTEXT DEFAULT NULL, ADD doctorPhone LONGTEXT DEFAULT NULL, ADD alt1Name LONGTEXT DEFAULT NULL, ADD alt1Relation LONGTEXT DEFAULT NULL, ADD alt1Phone LONGTEXT DEFAULT NULL, ADD alt1AltPhone LONGTEXT DEFAULT NULL, ADD alt2Name LONGTEXT DEFAULT NULL, ADD alt2Relation LONGTEXT DEFAULT NULL, ADD alt2Phone LONGTEXT DEFAULT NULL, ADD alt2AltPhone LONGTEXT DEFAULT NULL, ADD program LONGTEXT DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE user DROP token, DROP registered_local, DROP registered_utcoffset, DROP lastLogin_local, DROP lastLogin_utcoffset, DROP lastUpdated_local, DROP lastUpdated_utcoffset, DROP name, DROP participantType, DROP email, DROP birthday, DROP medicalConditions, DROP medications, DROP allergies, DROP address, DROP homePhone, DROP cellPhone, DROP doctorName, DROP doctorPhone, DROP alt1Name, DROP alt1Relation, DROP alt1Phone, DROP alt1AltPhone, DROP alt2Name, DROP alt2Relation, DROP alt2Phone, DROP alt2AltPhone, DROP program');
    }
}
