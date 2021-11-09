<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class VersionTrackingGoalsC extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(
        	'ALTER TABLE user                  '.
			'ADD golPEX TEXT DEFAULT NULL,     '.
			'ADD golMEX TEXT DEFAULT NULL,     '.
			'ADD golWEX TEXT DEFAULT NULL,     '.
			'ADD golWEIGHT TEXT DEFAULT NULL,  '.
			'ADD golBP TEXT DEFAULT NULL,      '.
			'ADD golCOGT TEXT DEFAULT NULL,    '.
			'ADD golRATE TEXT DEFAULT NULL     '
		);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(
        	'ALTER TABLE user '.
			'DROP golPEX,     ' .
			'DROP golMEX,     ' .
			'DROP golWEX,     ' .
			'DROP golWEIGHT,  ' .
			'DROP golBP,      ' .
			'DROP golCOGT,    ' .
			'DROP golRATE     '
		);
    }
}
