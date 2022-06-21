<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20220509165802 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE goal_setting_data (id INT AUTO_INCREMENT NOT NULL, user_id INT NOT NULL, goal VARCHAR(255) DEFAULT NULL, strategy VARCHAR(255) DEFAULT NULL, gs_when VARCHAR(255) DEFAULT NULL, gs_where VARCHAR(255) DEFAULT NULL, with_whom VARCHAR(255) DEFAULT NULL, how_one VARCHAR(255) DEFAULT NULL, how_two VARCHAR(255) DEFAULT NULL, how_three VARCHAR(255) DEFAULT NULL, how_four VARCHAR(255) DEFAULT NULL, how_five VARCHAR(255) DEFAULT NULL, how_six VARCHAR(255) DEFAULT NULL, barriers VARCHAR(255) DEFAULT NULL, alternatives VARCHAR(255) DEFAULT NULL, motivation INT DEFAULT NULL, confidence INT DEFAULT NULL, time_stamp DATETIME DEFAULT NULL, lesson_id INT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE goal_setting_data_example (id INT AUTO_INCREMENT NOT NULL, goal VARCHAR(255) DEFAULT NULL, strategy VARCHAR(255) DEFAULT NULL, gs_when VARCHAR(255) DEFAULT NULL, gs_where VARCHAR(255) DEFAULT NULL, with_whom VARCHAR(255) DEFAULT NULL, how_one VARCHAR(255) DEFAULT NULL, how_two VARCHAR(255) DEFAULT NULL, how_three VARCHAR(255) DEFAULT NULL, how_four VARCHAR(255) DEFAULT NULL, how_five VARCHAR(255) DEFAULT NULL, how_six VARCHAR(255) DEFAULT NULL, barriers VARCHAR(255) DEFAULT NULL, alternatives VARCHAR(255) DEFAULT NULL, motivation INT DEFAULT NULL, confidence INT DEFAULT NULL, lesson_id INT NOT NULL, top_three_text VARCHAR(255) DEFAULT NULL, ba_text VARCHAR(255) DEFAULT NULL, motivation_text VARCHAR(255) DEFAULT NULL, confidence_text VARCHAR(255) DEFAULT NULL, how_text VARCHAR(255) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE goal_setting_plan (id INT AUTO_INCREMENT NOT NULL, subtitle VARCHAR(255) NOT NULL, question_one VARCHAR(255) NOT NULL, question_two VARCHAR(255) DEFAULT NULL, main_question VARCHAR(255) NOT NULL, hint VARCHAR(255) NOT NULL, audio_file VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE goal_setting_strategies (id INT AUTO_INCREMENT NOT NULL, user_id INT NOT NULL, strategy_one VARCHAR(255) DEFAULT NULL, strategy_two VARCHAR(255) DEFAULT NULL, strategy_three VARCHAR(255) DEFAULT NULL, strategy_main VARCHAR(255) DEFAULT NULL, time_stamp DATETIME DEFAULT NULL, lesson_id INT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE lesson (id INT AUTO_INCREMENT NOT NULL, title VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE ml_decision (id INT AUTO_INCREMENT NOT NULL, user_id INT NOT NULL, current_page_id INT NOT NULL, decision_page_id INT NOT NULL, time_stamp DATETIME DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE page (id INT AUTO_INCREMENT NOT NULL, page_number INT NOT NULL, model VARCHAR(255) DEFAULT NULL, model_id INT DEFAULT NULL, template VARCHAR(255) NOT NULL, next_id INT NOT NULL, previous_id INT NOT NULL, title VARCHAR(255) DEFAULT NULL, lesson_id INT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE skills_quiz (id INT AUTO_INCREMENT NOT NULL, title VARCHAR(255) DEFAULT NULL, js VARCHAR(255) DEFAULT NULL, steps LONGTEXT NOT NULL COMMENT \'(DC2Type:array)\', banner VARCHAR(255) DEFAULT NULL, hints LONGTEXT NOT NULL COMMENT \'(DC2Type:array)\', path VARCHAR(255) DEFAULT NULL, query_string VARCHAR(255) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE training_access_log (id INT AUTO_INCREMENT NOT NULL, timestamp DATETIME NOT NULL, description LONGTEXT DEFAULT NULL, userId INT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE training_entries (entryId INT AUTO_INCREMENT NOT NULL, participantId INT NOT NULL, entryToken TINYTEXT NOT NULL, action TINYTEXT NOT NULL, timestamp_local TIME NOT NULL, timestamp_utcoffset TINYTEXT NOT NULL, entryType TINYTEXT NOT NULL, title TEXT NOT NULL, content TEXT NOT NULL, imageSaved INT NOT NULL, folderEntryId INT DEFAULT NULL, frequency INT DEFAULT NULL, PRIMARY KEY(entryId)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE training_events (eventId INT AUTO_INCREMENT NOT NULL, participantId INT NOT NULL, eventToken TINYTEXT NOT NULL, action TINYTEXT NOT NULL, timestamp_local DATETIME NOT NULL, timestamp_utcoffset TINYTEXT NOT NULL, eventType TINYTEXT NOT NULL, eventDate DATE NOT NULL, noSpecifiedTime INT NOT NULL, startTime TIME DEFAULT NULL, endTime TIME DEFAULT NULL, taskTitle TEXT NOT NULL, taskDescription TEXT NOT NULL, priority INT NOT NULL, reminderPriorSixth INT NOT NULL, reminderPriorQuarter INT NOT NULL, reminderPriorHalf INT NOT NULL, reminderPriorWhole INT NOT NULL, reminderAtEvent INT NOT NULL, completed INT NOT NULL, recurring INT NOT NULL, recurringStartDate DATE DEFAULT NULL, recurringEndDate DATE DEFAULT NULL, recurringFrequency TINYTEXT NOT NULL, recurringSunday INT NOT NULL, recurringMonday INT NOT NULL, recurringTuesday INT NOT NULL, recurringWednesday INT NOT NULL, recurringThursday INT NOT NULL, recurringFriday INT NOT NULL, recurringSaturday INT NOT NULL, recurringHide INT NOT NULL, isHealthTrack INT NOT NULL, PRIMARY KEY(eventId)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE user_log (id INT AUTO_INCREMENT NOT NULL, user_id INT NOT NULL, page_id INT NOT NULL, time_stamp DATETIME DEFAULT NULL, action VARCHAR(255) NOT NULL, object_clicked VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE video (id INT AUTO_INCREMENT NOT NULL, link VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE web_form_four (id INT AUTO_INCREMENT NOT NULL, back_id INT NOT NULL, next_id INT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE web_form_one (id INT AUTO_INCREMENT NOT NULL, question VARCHAR(255) NOT NULL, options TINYTEXT NOT NULL COMMENT \'(DC2Type:array)\', hint VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE web_form_one_data (id INT AUTO_INCREMENT NOT NULL, user_id INT NOT NULL, data_date DATETIME DEFAULT NULL, option_one VARCHAR(255) DEFAULT NULL, option_two VARCHAR(255) DEFAULT NULL, option_three VARCHAR(255) DEFAULT NULL, option_four VARCHAR(255) DEFAULT NULL, lesson_id INT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE web_form_six (id INT AUTO_INCREMENT NOT NULL, question VARCHAR(255) NOT NULL, break_text VARCHAR(255) DEFAULT NULL, back_id INT NOT NULL, previous_lesson INT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE web_form_three (id INT AUTO_INCREMENT NOT NULL, question VARCHAR(255) NOT NULL, correct VARCHAR(255) DEFAULT NULL, incorrect VARCHAR(255) DEFAULT NULL, hint VARCHAR(255) NOT NULL, correct_option VARCHAR(255) NOT NULL, incorrect_option VARCHAR(255) NOT NULL, incorrect_option_two VARCHAR(255) DEFAULT NULL, incorrect_option_three VARCHAR(255) DEFAULT NULL, image VARCHAR(255) DEFAULT NULL, `order` INT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE web_form_two (id INT AUTO_INCREMENT NOT NULL, question VARCHAR(255) NOT NULL, back_text VARCHAR(255) NOT NULL, next_text VARCHAR(255) NOT NULL, break_text VARCHAR(255) DEFAULT NULL, back_id INT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');

    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE goal_setting_data');
        $this->addSql('DROP TABLE goal_setting_data_example');
        $this->addSql('DROP TABLE goal_setting_plan');
        $this->addSql('DROP TABLE goal_setting_strategies');
        $this->addSql('DROP TABLE lesson');
        $this->addSql('DROP TABLE ml_decision');
        $this->addSql('DROP TABLE page');
        $this->addSql('DROP TABLE skills_quiz');
        $this->addSql('DROP TABLE training_access_log');
        $this->addSql('DROP TABLE training_entries');
        $this->addSql('DROP TABLE training_events');
        $this->addSql('DROP TABLE user_log');
        $this->addSql('DROP TABLE video');
        $this->addSql('DROP TABLE web_form_four');
        $this->addSql('DROP TABLE web_form_one');
        $this->addSql('DROP TABLE web_form_one_data');
        $this->addSql('DROP TABLE web_form_six');
        $this->addSql('DROP TABLE web_form_three');
        $this->addSql('DROP TABLE web_form_two');
    }
}
