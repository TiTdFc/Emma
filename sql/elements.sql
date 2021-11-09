-- phpMyAdmin SQL Dump
-- version 4.4.15.10
-- https://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Jul 17, 2018 at 10:03 PM
-- Server version: 5.7.22
-- PHP Version: 5.4.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dmn_db_01`
--

-- --------------------------------------------------------

--
-- Table structure for table `elements`
--

CREATE TABLE IF NOT EXISTS `elements` (
  `elementId` int(11) NOT NULL COMMENT 'Do not change elementId. If you must, then do a replace in the ''interactions'' table, and set the new value in the Elements struct of the app.',
  `elementType` text COLLATE utf8_unicode_ci NOT NULL,
  `context1` text COLLATE utf8_unicode_ci,
  `context2` text COLLATE utf8_unicode_ci,
  `context3` text COLLATE utf8_unicode_ci
) ENGINE=InnoDB AUTO_INCREMENT=120 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ENCRYPTION='Y' COMMENT='Do not change elementId. If you must, then do a replace in the ''interactions'' table, and set the new value in the Elements struct of the app.';

--
-- Dumping data for table `elements`
--

INSERT INTO `elements` (`elementId`, `elementType`, `context1`, `context2`, `context3`) VALUES
(1, 'view', 'login', NULL, NULL),
(2, 'view', 'settings', NULL, NULL),
(3, 'view', 'main', 'today', NULL),
(4, 'view', 'main', 'calendar', NULL),
(5, 'view', 'main', 'profile', NULL),
(6, 'view', 'main', 'notes', NULL),
(7, 'view', 'help', NULL, NULL),
(8, 'button', 'main', 'today', NULL),
(9, 'button', 'main', 'calendar', NULL),
(10, 'button', 'main', 'profile', NULL),
(11, 'button', 'main', 'notes', NULL),
(12, 'button', 'main', 'help', NULL),
(13, 'button', 'main', 'today', 'addEntryEvent'),
(14, 'item', 'main', 'today', 'schedule'),
(15, 'item', 'main', 'today', 'todo'),
(16, 'button', 'main', 'today', 'deleteTodo'),
(17, 'item', 'main', 'today', 'checkbox'),
(18, 'button', 'main', 'calendar', 'previousMonth'),
(19, 'button', 'main', 'calendar', 'nextMonth'),
(20, 'item', 'main', 'calendar', 'day'),
(21, 'button', 'main', 'calendar', 'gotoToday'),
(22, 'field', 'main', 'profile', NULL),
(23, 'button', 'main', 'profile', 'save'),
(24, 'button', 'main', 'notes', 'newNote'),
(25, 'button', 'main', 'notes', 'newJournal'),
(26, 'button', 'main', 'notes', 'deleteNote'),
(27, 'button', 'main', 'notes', 'deleteJournal'),
(28, 'item', 'main', 'notes', 'note'),
(29, 'item', 'main', 'notes', 'journal'),
(30, 'button', 'help', 'back', NULL),
(31, 'button', 'help', 'creatingEvent', NULL),
(32, 'button', 'help', 'overlappingEvents', NULL),
(33, 'button', 'help', 'editingEvent', NULL),
(34, 'button', 'help', 'profilePage', NULL),
(35, 'button', 'help', 'alarms', NULL),
(36, 'button', 'help', 'calendarPage', NULL),
(37, 'button', 'help', 'notesPage', NULL),
(38, 'button', 'help', 'journalPage', NULL),
(39, 'view', 'editEntryEvent', NULL, NULL),
(40, 'field', 'editEntryEvent', NULL, NULL),
(41, 'item', 'editEntryEvent', NULL, NULL),
(42, 'button', 'editEntryEvent', 'help', NULL),
(43, 'button', 'editEntryEvent', 'cancel', NULL),
(44, 'button', 'editEntryEvent', 'save', NULL),
(45, 'alert', 'editEntryEvent', 'enterDescription', NULL),
(46, 'button', 'editEntryEvent', 'enterDescriptionAlert', 'okay'),
(47, 'alert', 'editEntryEvent', 'enterStartTime', NULL),
(48, 'button', 'editEntryEvent', 'enterStartTimeAlert', 'okay'),
(49, 'alert', 'editEntryEvent', 'schedulingConflict', NULL),
(50, 'button', 'editEntryEvent', 'schedulingConflictAlert', 'okay'),
(51, 'alert', 'editEntryEvent', 'enterEndTime', NULL),
(52, 'button', 'editEntryEvent', 'enterEndTimeAlert', 'okay'),
(53, 'alert', 'profile', 'invalidBirthday', NULL),
(54, 'button', 'profile', 'invalidBirthdayAlert', 'okay'),
(55, 'field', 'main', 'notes', 'searchNotes'),
(56, 'field', 'main', 'notes', 'searchJournal'),
(57, 'view', 'editNoteJournalEntry', '', NULL),
(58, 'view', 'viewNoteJournalEntry', '', NULL),
(59, 'field', 'editNoteJournalEntry', NULL, NULL),
(60, 'button', 'editNoteJournalEntry', 'close', NULL),
(61, 'button', 'editNoteJournalEntry', 'picture', NULL),
(62, 'button', 'editNoteJournalEntry', 'save', NULL),
(63, 'button', 'viewNoteJournalEntry', 'close', NULL),
(64, 'button', 'viewNoteJournalEntry', 'delete', NULL),
(65, 'button', 'viewNoteJournalEntry', 'edit', NULL),
(66, 'item', 'viewNoteJournalEntry', 'picture', NULL),
(67, 'button', 'viewNoteJournalEntry', 'picture', 'close'),
(68, 'field', 'login', NULL, NULL),
(69, 'button', 'login', 'login', NULL),
(70, 'button', 'login', 'forgotUserName', NULL),
(71, 'button', 'login', 'newUser', NULL),
(72, 'button', 'login', 'settings', NULL),
(73, 'field', 'settings', NULL, NULL),
(74, 'button', 'settings', 'done', NULL),
(75, 'alert', 'milestone', NULL, NULL),
(76, 'button', 'milestoneAlert', 'dismiss', NULL),
(77, 'button', 'milestoneAlert', 'recordAccomplishment', NULL),
(78, 'alert', 'reminder', NULL, NULL),
(79, 'alert', 'training', NULL, NULL),
(80, 'button', 'reminderAlert', 'okay', NULL),
(81, 'button', 'trainingAlert', 'okay', NULL),
(82, 'button', 'editEntryEvent', 'delete', NULL),
(83, 'alert', 'reminderPrior', NULL, NULL),
(84, 'button', 'reminderPriorAlert', 'okay', NULL),
(85, 'alert', 'loginReentry', NULL, NULL),
(86, 'button', 'loginReentryAlert', 'okay', NULL),
(87, 'alert', 'save', NULL, NULL),
(88, 'button', 'saveAlert', 'save', NULL),
(89, 'button', 'saveAlert', 'dontSave', NULL),
(90, 'alert', 'timeSelect', NULL, NULL),
(91, 'button', 'timeSelectAlert', 'cancel', NULL),
(92, 'button', 'timeSelectAlert', 'save', NULL),
(93, 'alert', 'calendarSelect', NULL, NULL),
(94, 'button', 'calendarSelectAlert', 'cancel', NULL),
(95, 'button', 'calendarSelectAlert', 'okay', NULL),
(96, 'button', 'calendarSelectAlert', 'repeatForever', NULL),
(97, 'alert', 'recurringEvent', NULL, NULL),
(98, 'button', 'recurringEventAlert', 'cancel', NULL),
(99, 'button', 'recurringEventAlert', 'allFutureEvents', NULL),
(100, 'button', 'recurringEventAlert', 'onlyThisEvent', NULL),
(101, 'view', 'event', NULL, NULL),
(102, 'button', 'viewEvent', 'close', NULL),
(103, 'button', 'viewEvent', 'delete', NULL),
(104, 'button', 'viewEvent', 'edit', NULL),
(105, 'button', 'viewNoteJournalEntry', 'picture', 'delete'),
(106, 'item', 'noteJournalEntry', 'picture', NULL),
(110, 'item', 'main', 'today', 'addRecognized'),
(111, 'item', 'main', 'today', 'addPredicted'),
(112, 'item', 'main', 'today', 'removeRecognized'),
(113, 'item', 'main', 'today', 'removePredicted'),
(114, 'item', 'main', 'today', 'deleteRecognized'),
(115, 'item', 'main', 'today', 'deletePredicted'),
(116, 'item', 'main', 'today', 'completeRecognized'),
(117, 'item', 'main', 'today', 'completePredicted'),
(118, 'alert', 'prompt', NULL, NULL),
(119, 'button', 'promptAlert', 'okay', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `elements`
--
ALTER TABLE `elements`
  ADD PRIMARY KEY (`elementId`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `elements`
--
ALTER TABLE `elements`
  MODIFY `elementId` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Do not change elementId. If you must, then do a replace in the ''interactions'' table, and set the new value in the Elements struct of the app.',AUTO_INCREMENT=120;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
