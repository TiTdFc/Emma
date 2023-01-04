<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20220915181055 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE training_events ADD healthTrackGoal VARCHAR(255) DEFAULT NULL, ADD reminderPrior INT UNSIGNED NOT NULL, CHANGE eventToken eventToken VARCHAR(255) NOT NULL, CHANGE timestamp_utcoffset timestamp_utcoffset VARCHAR(5) NOT NULL, CHANGE noSpecifiedTime noSpecifiedTime TINYINT(1) NOT NULL, CHANGE taskTitle taskTitle LONGTEXT NOT NULL, CHANGE taskDescription taskDescription LONGTEXT NOT NULL, CHANGE priority priority TINYINT(1) NOT NULL, CHANGE reminderPriorSixth reminderPriorSixth TINYINT(1) NOT NULL, CHANGE reminderPriorQuarter reminderPriorQuarter TINYINT(1) NOT NULL, CHANGE reminderPriorHalf reminderPriorHalf TINYINT(1) NOT NULL, CHANGE reminderPriorWhole reminderPriorWhole TINYINT(1) NOT NULL, CHANGE reminderAtEvent reminderAtEvent TINYINT(1) NOT NULL, CHANGE completed completed TINYINT(1) NOT NULL, CHANGE recurring recurring TINYINT(1) NOT NULL, CHANGE recurringSunday recurringSunday TINYINT(1) NOT NULL, CHANGE recurringMonday recurringMonday TINYINT(1) NOT NULL, CHANGE recurringTuesday recurringTuesday TINYINT(1) NOT NULL, CHANGE recurringWednesday recurringWednesday TINYINT(1) NOT NULL, CHANGE recurringThursday recurringThursday TINYINT(1) NOT NULL, CHANGE recurringFriday recurringFriday TINYINT(1) NOT NULL, CHANGE recurringSaturday recurringSaturday TINYINT(1) NOT NULL, CHANGE recurringHide recurringHide TINYINT(1) NOT NULL, CHANGE isHealthTrack isHealthTrack TINYINT(1) NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE training_events DROP healthTrackGoal, DROP reminderPrior, CHANGE eventToken eventToken TINYTEXT NOT NULL, CHANGE timestamp_utcoffset timestamp_utcoffset TINYTEXT NOT NULL, CHANGE noSpecifiedTime noSpecifiedTime INT NOT NULL, CHANGE taskTitle taskTitle TEXT NOT NULL, CHANGE taskDescription taskDescription TEXT NOT NULL, CHANGE priority priority INT NOT NULL, CHANGE reminderPriorSixth reminderPriorSixth INT NOT NULL, CHANGE reminderPriorQuarter reminderPriorQuarter INT NOT NULL, CHANGE reminderPriorHalf reminderPriorHalf INT NOT NULL, CHANGE reminderPriorWhole reminderPriorWhole INT NOT NULL, CHANGE reminderAtEvent reminderAtEvent INT NOT NULL, CHANGE completed completed INT NOT NULL, CHANGE recurring recurring INT NOT NULL, CHANGE recurringSunday recurringSunday INT NOT NULL, CHANGE recurringMonday recurringMonday INT NOT NULL, CHANGE recurringTuesday recurringTuesday INT NOT NULL, CHANGE recurringWednesday recurringWednesday INT NOT NULL, CHANGE recurringThursday recurringThursday INT NOT NULL, CHANGE recurringFriday recurringFriday INT NOT NULL, CHANGE recurringSaturday recurringSaturday INT NOT NULL, CHANGE recurringHide recurringHide INT NOT NULL, CHANGE isHealthTrack isHealthTrack INT NOT NULL');
    }
}
