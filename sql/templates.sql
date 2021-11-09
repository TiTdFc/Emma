-- noinspection SqlDialectInspectionForFile

-- noinspection SqlNoDataSourceInspectionForFile

DROP TABLE IF EXISTS `dat_typs`;
DROP TABLE IF EXISTS `tpl_defs`;
DROP TABLE IF EXISTS `fld_defs`;
DROP TABLE IF EXISTS `fld_rel_tpl_defs`;
DROP TABLE IF EXISTS `fld_grps`;
DROP TABLE IF EXISTS `flds`;

-- structural definition:

-- defines a data type:
CREATE TABLE `dat_typs` (
  `id` 			INT NOT NULL AUTO_INCREMENT,
  `name` 		TINYTEXT DEFAULT NULL,
  `title` 		TEXT DEFAULT NULL,
  					PRIMARY KEY (`id`)) ENGINE = InnoDB;
  					
INSERT INTO `dat_typs`(`id`, `name`, `title`) VALUES ( 1, "int", 			"Integer");
INSERT INTO `dat_typs`(`id`, `name`, `title`) VALUES ( 2, "float", 		"Floating Point");
INSERT INTO `dat_typs`(`id`, `name`, `title`) VALUES ( 3, "string",		"String");
INSERT INTO `dat_typs`(`id`, `name`, `title`) VALUES ( 4, "date", 		"Date");
INSERT INTO `dat_typs`(`id`, `name`, `title`) VALUES ( 5, "time", 		"Time");
INSERT INTO `dat_typs`(`id`, `name`, `title`) VALUES ( 6, "longstring",	"Long String");

-- defines a template; key field is used for note (entry) display name:
CREATE TABLE `tpl_defs` (
  `id` 			INT NOT NULL AUTO_INCREMENT,
  `name` 		TINYTEXT DEFAULT NULL,
  `title` 		TEXT DEFAULT NULL,
  `key_fld_id` INT NOT NULL,
  `x_factor` 	INT NOT NULL,
  					PRIMARY KEY (`id`)) ENGINE = InnoDB;

INSERT INTO `tpl_defs`(`id`, `name`, `title`, `key_fld_id`, `x_factor`) VALUES ( 1, "practitioner", 	"Doctor", 			1, 150);
INSERT INTO `tpl_defs`(`id`, `name`, `title`, `key_fld_id`, `x_factor`) VALUES ( 2, "immunization", 	"Immunization", 	5, 150);
INSERT INTO `tpl_defs`(`id`, `name`, `title`, `key_fld_id`, `x_factor`) VALUES ( 3, "condition", 		"Condition", 		1, 150);
INSERT INTO `tpl_defs`(`id`, `name`, `title`, `key_fld_id`, `x_factor`) VALUES ( 4, "medication", 		"Medication", 		1, 150);
INSERT INTO `tpl_defs`(`id`, `name`, `title`, `key_fld_id`, `x_factor`) VALUES ( 5, "appointment", 	"appointment",		1, 150);

-- defines a field:
CREATE TABLE `fld_defs` (
  `id` 			INT NOT NULL AUTO_INCREMENT,
  `name` 		TINYTEXT DEFAULT NULL,
  `title` 		TEXT DEFAULT NULL,
  `dat_typ_id` INT NOT NULL,
  					PRIMARY KEY (`id`)) ENGINE = InnoDB;
  					
INSERT INTO `fld_defs`(`id`, `name`, `title`, `dat_typ_id`) VALUES ( 1, "name", 		"Name", 				3);
INSERT INTO `fld_defs`(`id`, `name`, `title`, `dat_typ_id`) VALUES ( 2, "phone", 	"Phone Number", 	3);
INSERT INTO `fld_defs`(`id`, `name`, `title`, `dat_typ_id`) VALUES ( 3, "address", 	"Address", 			3);
INSERT INTO `fld_defs`(`id`, `name`, `title`, `dat_typ_id`) VALUES ( 4, "details", 	"Details", 			6);

INSERT INTO `fld_defs`(`id`, `name`, `title`, `dat_typ_id`) VALUES ( 5, "vaccine", 	"Vaccine", 			3);
INSERT INTO `fld_defs`(`id`, `name`, `title`, `dat_typ_id`) VALUES ( 6, "date", 		"Date", 				3);

INSERT INTO `fld_defs`(`id`, `name`, `title`, `dat_typ_id`) VALUES ( 7, "dosage", 	"Dosage",			3);
INSERT INTO `fld_defs`(`id`, `name`, `title`, `dat_typ_id`) VALUES ( 8, "when", 		"When",				3);

INSERT INTO `fld_defs`(`id`, `name`, `title`, `dat_typ_id`) VALUES ( 9, "reason", 	"Reason",			3);

-- defines relationship: defined fields with defined templates:
CREATE TABLE `fld_rel_tpl_defs` (
  `id` 			INT NOT NULL AUTO_INCREMENT,
  `fld_def_id`	INT NOT NULL,
  `tpl_def_id` INT NOT NULL,
  `sequence` 	INT NOT NULL,
  					PRIMARY KEY (`id`)) ENGINE = InnoDB;
  					
INSERT INTO `fld_rel_tpl_defs`(`id`, `fld_def_id`, `tpl_def_id`, `sequence`) VALUES ( 1,  1,  1,  1);
INSERT INTO `fld_rel_tpl_defs`(`id`, `fld_def_id`, `tpl_def_id`, `sequence`) VALUES ( 2,  2,  1,  2);
INSERT INTO `fld_rel_tpl_defs`(`id`, `fld_def_id`, `tpl_def_id`, `sequence`) VALUES ( 3,  3,  1,  3);
INSERT INTO `fld_rel_tpl_defs`(`id`, `fld_def_id`, `tpl_def_id`, `sequence`) VALUES ( 4,  4,  1,  4);

INSERT INTO `fld_rel_tpl_defs`(`id`, `fld_def_id`, `tpl_def_id`, `sequence`) VALUES ( 5,  5,  2,  1);
INSERT INTO `fld_rel_tpl_defs`(`id`, `fld_def_id`, `tpl_def_id`, `sequence`) VALUES ( 6,  6,  2,  2);
INSERT INTO `fld_rel_tpl_defs`(`id`, `fld_def_id`, `tpl_def_id`, `sequence`) VALUES ( 7,  4,  2,  3);

INSERT INTO `fld_rel_tpl_defs`(`id`, `fld_def_id`, `tpl_def_id`, `sequence`) VALUES ( 8,  1,  3,  1);
INSERT INTO `fld_rel_tpl_defs`(`id`, `fld_def_id`, `tpl_def_id`, `sequence`) VALUES ( 9,  6,  3,  2);
INSERT INTO `fld_rel_tpl_defs`(`id`, `fld_def_id`, `tpl_def_id`, `sequence`) VALUES (10,  4,  3,  3);

INSERT INTO `fld_rel_tpl_defs`(`id`, `fld_def_id`, `tpl_def_id`, `sequence`) VALUES (11,  1,  4,  1);
INSERT INTO `fld_rel_tpl_defs`(`id`, `fld_def_id`, `tpl_def_id`, `sequence`) VALUES (12,  7,  4,  2);
INSERT INTO `fld_rel_tpl_defs`(`id`, `fld_def_id`, `tpl_def_id`, `sequence`) VALUES (13,  8,  4,  3);
INSERT INTO `fld_rel_tpl_defs`(`id`, `fld_def_id`, `tpl_def_id`, `sequence`) VALUES (14,  4,  4,  4);

INSERT INTO `fld_rel_tpl_defs`(`id`, `fld_def_id`, `tpl_def_id`, `sequence`) VALUES (15,  1,  5,  1);
INSERT INTO `fld_rel_tpl_defs`(`id`, `fld_def_id`, `tpl_def_id`, `sequence`) VALUES (16,  6,  5,  2);
INSERT INTO `fld_rel_tpl_defs`(`id`, `fld_def_id`, `tpl_def_id`, `sequence`) VALUES (17,  9,  5,  3);
INSERT INTO `fld_rel_tpl_defs`(`id`, `fld_def_id`, `tpl_def_id`, `sequence`) VALUES (18,  4,  5,  4);

-- collected value containment:

-- defines a group of valued fields, associated with a note (entry):
CREATE TABLE `fld_grps` (
  `id` 			INT NOT NULL AUTO_INCREMENT,
  `tpl_def_id` INT NOT NULL,
  `nte_id` 		INT NOT NULL,
  					PRIMARY KEY (`id`)) ENGINE = InnoDB;

-- defines valued fields, associated with a group:
CREATE TABLE `flds` (
  `id` 			INT NOT NULL AUTO_INCREMENT,
  `fld_grp_id` INT NOT NULL,
  `fld_def_id` INT NOT NULL,
  `value`	 	TEXT DEFAULT NULL,
  					PRIMARY KEY (`id`)) ENGINE = InnoDB;

