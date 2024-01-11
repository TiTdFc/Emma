<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240109204529 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Creates app_error_record table, used to track app errors.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE app_error_record (id INT AUTO_INCREMENT NOT NULL, user_id INT DEFAULT NULL, created_at DATETIME NOT NULL, app_created_at DATETIME NOT NULL, title VARCHAR(255) NOT NULL, message LONGTEXT NOT NULL, INDEX IDX_CF9C0695A76ED395 (user_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE app_error_record ADD CONSTRAINT FK_CF9C0695A76ED395 FOREIGN KEY (user_id) REFERENCES user (participantId)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE app_error_record');
    }
}
