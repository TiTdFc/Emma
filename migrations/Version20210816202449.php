<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20210816202449 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add user medications id columns';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE user ADD mtet1 VARCHAR(36) DEFAULT NULL, ADD mtet2 VARCHAR(36) DEFAULT NULL, ADD mtet3 VARCHAR(36) DEFAULT NULL, ADD mtet4 VARCHAR(36) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE user DROP mtet1, DROP mtet2, DROP mtet3, DROP mtet4');
    }
}
