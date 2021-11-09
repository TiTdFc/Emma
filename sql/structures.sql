-- noinspection SqlDialectInspectionForFile

-- noinspection SqlNoDataSourceInspectionForFile

-- -----------------------------------------------------
-- `sessions` associated with a definition id and a user id;
-- use `val_txt` fields to store TIME, DATE, and DATETIME strings
-- -----------------------------------------------------

CREATE TABLE `session_defs` (
  `id` 			INT NOT NULL AUTO_INCREMENT,
  `dat_typ` 	INT DEFAULT NULL,
  `name` 		TINYTEXT DEFAULT NULL,
  					PRIMARY KEY (`id`)) ENGINE = InnoDB;

CREATE TABLE `sessions` (
  `id` 			INT NOT NULL AUTO_INCREMENT,
  `usr_id` 		INT NOT NULL,
  `def_id` 		INT DEFAULT NULL,
  `timestamp` 	DATETIME DEFAULT NULL,
  					PRIMARY KEY (`id`)) ENGINE = InnoDB;

-- -----------------------------------------------------
-- `data_points` associated with a session and a data point definition id (def_id):
-- `data_points` data points that are grouped under a session:
-- -----------------------------------------------------

CREATE TABLE `data_point_defs` (
  `id` 			INT NOT NULL AUTO_INCREMENT,
  `dat_typ` 	INT DEFAULT NULL,
  `name` 		TINYTEXT DEFAULT NULL,
  					PRIMARY KEY (`id`)) ENGINE = InnoDB;

CREATE TABLE `data_points` (
  `id` 			INT NOT NULL AUTO_INCREMENT,
  `ses_id` 		INT NOT NULL,
  `dat_typ` 	INT DEFAULT NULL,
  `def_id` 		INT DEFAULT NULL,
  `val_int` 	INT DEFAULT NULL,
  `val_dbl` 	DOUBLE PRECISION DEFAULT NULL,
  `val_txt` 	TEXT DEFAULT NULL,
  					PRIMARY KEY (`id`)) ENGINE = InnoDB;

-- -----------------------------------------------------
-- `tracking_points` associated with a user and a tracking point definition id (def_id):
-- `tracking_points` isolated tracking data points with timestamps:
-- -----------------------------------------------------

CREATE TABLE `tracking_point_defs` (
  `id` 			INT NOT NULL AUTO_INCREMENT,
  `dat_typ` 	INT DEFAULT NULL,
  `name` 		TINYTEXT DEFAULT NULL,
  					PRIMARY KEY (`id`)) ENGINE = InnoDB;

CREATE TABLE `tracking_points` (
  `id` 			INT NOT NULL AUTO_INCREMENT,
  `usr_id` 		INT NOT NULL,
  `dat_typ` 	INT DEFAULT NULL,
  `def_id` 		INT DEFAULT NULL,
  `val_int` 	INT DEFAULT NULL,
  `val_dbl` 	DOUBLE PRECISION DEFAULT NULL,
  `val_txt` 	TEXT DEFAULT NULL,
  `timestamp` 	DATETIME DEFAULT NULL,
  					PRIMARY KEY (`id`)) ENGINE = InnoDB;
  					

-- -----------------------------------------------------
-- `settings_groups` associated with a type and a user;
-- use `val_txt` fields to store TIME, DATE, and DATETIME strings
-- -----------------------------------------------------

CREATE TABLE `settings_group_defs` (
  `id` 			INT NOT NULL AUTO_INCREMENT,
  `name` 		TINYTEXT DEFAULT NULL,
  					PRIMARY KEY (`id`)) ENGINE = InnoDB;

CREATE TABLE `settings_groups` (
  `id` 			INT NOT NULL AUTO_INCREMENT,
  `usr_id` 		INT NOT NULL,
  `def_id` 		INT DEFAULT NULL,
  					PRIMARY KEY (`id`)) ENGINE = InnoDB;

-- -----------------------------------------------------
-- `setting_points` associated with a session and a data point definition id (def_id):
-- `setting_points` data points that are grouped under a session:
-- -----------------------------------------------------

CREATE TABLE `setting_point_defs` (
  `id` 			INT NOT NULL AUTO_INCREMENT,
  `dat_typ` 	INT DEFAULT NULL,
  `name` 		TINYTEXT DEFAULT NULL,
  					PRIMARY KEY (`id`)) ENGINE = InnoDB;

CREATE TABLE `setting_points` (
  `id` 			INT NOT NULL AUTO_INCREMENT,
  `grp_id` 		INT NOT NULL,
  `dat_typ` 	INT DEFAULT NULL,
  `def_id` 		INT DEFAULT NULL,
  `val_int` 	INT DEFAULT NULL,
  `val_dbl` 	DOUBLE PRECISION DEFAULT NULL,
  `val_txt` 	TEXT DEFAULT NULL,
  					PRIMARY KEY (`id`)) ENGINE = InnoDB;

-- -----------------------------------------------------
-- `property_groups` associated with a type and an owner id (own_id, type is in own_typ);
-- use `val_txt` fields to store TIME, DATE, and DATETIME strings
-- -----------------------------------------------------

CREATE TABLE `property_group_defs` (
  `id` 			INT NOT NULL AUTO_INCREMENT,
  `own_typ`		INT DEFAULT NULL,
  `name` 		TINYTEXT DEFAULT NULL,
  					PRIMARY KEY (`id`)) ENGINE = InnoDB;

CREATE TABLE `property_groups` (
  `id` 			INT NOT NULL AUTO_INCREMENT,
  `own_id` 		INT NOT NULL,
  `own_typ`		INT DEFAULT NULL,
  `def_id` 		INT DEFAULT NULL,
  					PRIMARY KEY (`id`)) ENGINE = InnoDB;

-- -----------------------------------------------------
-- `property_points` associated with a session and a data point definition id (def_id):
-- `property_points` data points that are grouped under a session:
-- -----------------------------------------------------

CREATE TABLE `property_point_defs` (
  `id` 			INT NOT NULL AUTO_INCREMENT,
  `dat_typ` 	INT DEFAULT NULL,
  `name` 		TINYTEXT DEFAULT NULL,
  					PRIMARY KEY (`id`)) ENGINE = InnoDB;

CREATE TABLE `property_points` (
  `id` 			INT NOT NULL AUTO_INCREMENT,
  `grp_id` 		INT NOT NULL,
  `dat_typ` 	INT DEFAULT NULL,
  `def_id` 		INT DEFAULT NULL,
  `val_int` 	INT DEFAULT NULL,
  `val_dbl` 	DOUBLE PRECISION DEFAULT NULL,
  `val_txt` 	TEXT DEFAULT NULL,
  					PRIMARY KEY (`id`)) ENGINE = InnoDB;

