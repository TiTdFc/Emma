<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class VersionUserMedsIdCols extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE user ADD mteId1 INT NOT NULL, ADD mteId2 INT NOT NULL, ADD mteId3 INT NOT NULL, ADD mteId4 INT NOT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE user DROP mteId1, DROP mteId2, DROP mteId3, DROP mteId4');
    }
}
