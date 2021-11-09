-- phpMyAdmin SQL Dump
-- version 4.4.15.10
-- https://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Jul 17, 2018 at 10:02 PM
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ENCRYPTION='Y' COMMENT='Do not change elementId. If you must, then do a replace in the ''interactions'' table, and set the new value in the Elements struct of the app.';

-- --------------------------------------------------------

--
-- Table structure for table `entries`
--

CREATE TABLE IF NOT EXISTS `entries` (
  `entryId` int(11) unsigned NOT NULL,
  `participantId` int(11) unsigned NOT NULL,
  `timestamp_local` datetime NOT NULL,
  `timestamp_utcoffset` varchar(5) COLLATE utf8_unicode_ci NOT NULL,
  `entryToken` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `entryType` text COLLATE utf8_unicode_ci NOT NULL,
  `action` text COLLATE utf8_unicode_ci,
  `title` text COLLATE utf8_unicode_ci,
  `content` text COLLATE utf8_unicode_ci,
  `imageSaved` tinyint(1) unsigned NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ENCRYPTION='Y';

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE IF NOT EXISTS `events` (
  `eventId` int(10) unsigned NOT NULL,
  `participantId` int(10) unsigned NOT NULL,
  `eventToken` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `action` text COLLATE utf8_unicode_ci NOT NULL,
  `timestamp_local` datetime NOT NULL,
  `timestamp_utcoffset` varchar(5) COLLATE utf8_unicode_ci NOT NULL,
  `eventType` text COLLATE utf8_unicode_ci NOT NULL,
  `eventDate` date NOT NULL,
  `noSpecifiedTime` tinyint(1) unsigned NOT NULL,
  `startTime` time DEFAULT NULL,
  `endTime` time DEFAULT NULL,
  `taskDescription` text COLLATE utf8_unicode_ci NOT NULL,
  `priority` tinyint(1) unsigned NOT NULL,
  `reminderPrior` int(10) unsigned NOT NULL,
  `reminderAtEvent` tinyint(1) unsigned NOT NULL,
  `completed` tinyint(1) unsigned NOT NULL,
  `recurring` tinyint(1) unsigned NOT NULL,
  `recurringStartDate` date DEFAULT NULL,
  `recurringEndDate` date DEFAULT NULL,
  `recurringFrequency` text COLLATE utf8_unicode_ci NOT NULL,
  `recurringSunday` tinyint(1) unsigned NOT NULL,
  `recurringMonday` tinyint(1) unsigned NOT NULL,
  `recurringTuesday` tinyint(1) unsigned NOT NULL,
  `recurringWednesday` tinyint(1) unsigned NOT NULL,
  `recurringThursday` tinyint(1) unsigned NOT NULL,
  `recurringFriday` tinyint(1) unsigned NOT NULL,
  `recurringSaturday` tinyint(1) unsigned NOT NULL,
  `recurringHide` tinyint(1) unsigned NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ENCRYPTION='Y';

-- --------------------------------------------------------

--
-- Table structure for table `interactions`
--

CREATE TABLE IF NOT EXISTS `interactions` (
  `interactionId` int(11) unsigned NOT NULL,
  `participantId` int(11) unsigned NOT NULL,
  `elementId` int(10) unsigned NOT NULL,
  `timestamp_local` datetime NOT NULL,
  `timestamp_utcoffset` varchar(5) COLLATE utf8_unicode_ci NOT NULL,
  `interaction` text COLLATE utf8_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ENCRYPTION='Y';

-- --------------------------------------------------------

--
-- Table structure for table `participants`
--

CREATE TABLE IF NOT EXISTS `participants` (
  `participantId` int(10) unsigned NOT NULL,
  `userName` text COLLATE utf8_unicode_ci NOT NULL,
  `password` text COLLATE utf8_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `registered_local` datetime NOT NULL,
  `registered_utcoffset` varchar(5) COLLATE utf8_unicode_ci NOT NULL,
  `lastLogin_local` datetime DEFAULT NULL,
  `lastLogin_utcoffset` varchar(5) COLLATE utf8_unicode_ci DEFAULT NULL,
  `lastUpdated_local` datetime NOT NULL,
  `lastUpdated_utcoffset` varchar(5) COLLATE utf8_unicode_ci NOT NULL,
  `name` text COLLATE utf8_unicode_ci,
  `email` text COLLATE utf8_unicode_ci,
  `birthday` date DEFAULT NULL,
  `medicalConditions` text COLLATE utf8_unicode_ci,
  `medications` text COLLATE utf8_unicode_ci,
  `allergies` text COLLATE utf8_unicode_ci,
  `address` text COLLATE utf8_unicode_ci,
  `homePhone` text COLLATE utf8_unicode_ci,
  `cellPhone` text COLLATE utf8_unicode_ci,
  `doctorName` text COLLATE utf8_unicode_ci,
  `doctorPhone` text COLLATE utf8_unicode_ci,
  `alt1Name` text COLLATE utf8_unicode_ci,
  `alt1Relation` text COLLATE utf8_unicode_ci,
  `alt1Phone` text COLLATE utf8_unicode_ci,
  `alt1AltPhone` text COLLATE utf8_unicode_ci,
  `alt2Name` text COLLATE utf8_unicode_ci,
  `alt2Relation` text COLLATE utf8_unicode_ci,
  `alt2Phone` text COLLATE utf8_unicode_ci,
  `alt2AltPhone` text COLLATE utf8_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci ENCRYPTION='Y';

-- --------------------------------------------------------

--
-- Table structure for table `smarthome_events`
--

CREATE TABLE IF NOT EXISTS `smarthome_events` (
  `eventId` int(10) unsigned NOT NULL,
  `eventToken` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `participantId` int(10) unsigned NOT NULL,
  `timestamp_local` datetime NOT NULL,
  `timestamp_utcoffset` varchar(5) COLLATE utf8_unicode_ci NOT NULL,
  `action` text COLLATE utf8_unicode_ci NOT NULL,
  `activityId` int(10) unsigned NOT NULL,
  `activityName` text COLLATE utf8_unicode_ci NOT NULL,
  `activityType` text COLLATE utf8_unicode_ci NOT NULL,
  `activityTime_local` datetime NOT NULL,
  `activityTime_utcoffset` varchar(5) COLLATE utf8_unicode_ci NOT NULL,
  `completed` tinyint(1) unsigned NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `smarthome_interactions`
--

CREATE TABLE IF NOT EXISTS `smarthome_interactions` (
  `interactionId` int(10) unsigned NOT NULL,
  `participantId` int(11) unsigned NOT NULL,
  `elementId` int(10) unsigned NOT NULL,
  `timestamp_local` datetime NOT NULL,
  `timestamp_utcoffset` varchar(5) COLLATE utf8_unicode_ci NOT NULL,
  `interaction` text COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `elements`
--
ALTER TABLE `elements`
  ADD PRIMARY KEY (`elementId`);

--
-- Indexes for table `entries`
--
ALTER TABLE `entries`
  ADD PRIMARY KEY (`entryId`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`eventId`);

--
-- Indexes for table `interactions`
--
ALTER TABLE `interactions`
  ADD PRIMARY KEY (`interactionId`);

--
-- Indexes for table `participants`
--
ALTER TABLE `participants`
  ADD PRIMARY KEY (`participantId`);

--
-- Indexes for table `smarthome_events`
--
ALTER TABLE `smarthome_events`
  ADD PRIMARY KEY (`eventId`);

--
-- Indexes for table `smarthome_interactions`
--
ALTER TABLE `smarthome_interactions`
  ADD PRIMARY KEY (`interactionId`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `elements`
--
ALTER TABLE `elements`
  MODIFY `elementId` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Do not change elementId. If you must, then do a replace in the ''interactions'' table, and set the new value in the Elements struct of the app.';
--
-- AUTO_INCREMENT for table `entries`
--
ALTER TABLE `entries`
  MODIFY `entryId` int(11) unsigned NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `eventId` int(10) unsigned NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `interactions`
--
ALTER TABLE `interactions`
  MODIFY `interactionId` int(11) unsigned NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `participants`
--
ALTER TABLE `participants`
  MODIFY `participantId` int(10) unsigned NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `smarthome_events`
--
ALTER TABLE `smarthome_events`
  MODIFY `eventId` int(10) unsigned NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `smarthome_interactions`
--
ALTER TABLE `smarthome_interactions`
  MODIFY `interactionId` int(10) unsigned NOT NULL AUTO_INCREMENT;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
