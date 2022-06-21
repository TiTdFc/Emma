<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20220601191148 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE goal_setting_two (id INT AUTO_INCREMENT NOT NULL, header VARCHAR(255) NOT NULL, option_one VARCHAR(255) NOT NULL, option_two VARCHAR(255) NOT NULL, option_three VARCHAR(255) NOT NULL, option_four VARCHAR(255) NOT NULL, option_five VARCHAR(255) NOT NULL, option_six VARCHAR(255) DEFAULT NULL, option_seven VARCHAR(255) DEFAULT NULL, option_eight VARCHAR(255) DEFAULT NULL, hint VARCHAR(255) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
	}

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE goal_setting_two');
	}
}
