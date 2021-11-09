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
        	'ALTER TABLE user   		               	'.
			'ADD golPEX 	LONGTEXT DEFAULT NULL,     	'.
			'ADD golMEX 	LONGTEXT DEFAULT NULL,     	'.
			'ADD golWEX		LONGTEXT DEFAULT NULL,     	'.
			'ADD golWEIGHT 	LONGTEXT DEFAULT NULL,		'.
			'ADD golBP 		LONGTEXT DEFAULT NULL,      '.
			'ADD golCOGT 	LONGTEXT DEFAULT NULL,   	'.
			'ADD golRATE 	LONGTEXT DEFAULT NULL     	'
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
