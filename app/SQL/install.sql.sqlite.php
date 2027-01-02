<?php
$GLOBALS['SQL_CREATE_DB'] = <<<'SQL'
SELECT 1;	-- Do nothing for SQLite
SQL;

$GLOBALS['SQL_CREATE_TABLES'] = <<<'SQL'
CREATE TABLE IF NOT EXISTS `category` (
	`id` INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,	-- 1 is the default category, which cannot be deleted
	`name` VARCHAR(191) NOT NULL,
	`kind` SMALLINT DEFAULT 0,	-- FreshRSS_Category::KIND_*, 1.20.0
	`lastUpdate` BIGINT DEFAULT 0,	-- 1.20.0
	`priority` SMALLINT NOT NULL DEFAULT 10,	-- v1.32.0
	`error` BIGINT DEFAULT 0,	-- Date of the last error, or 0, v1.29.0
	`attributes` TEXT,	-- v1.15.0
	UNIQUE (`name`)
);

CREATE TABLE IF NOT EXISTS `feed` (
	`id` INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
	`url` VARCHAR(32768) NOT NULL,
	`kind` SMALLINT DEFAULT 0,	-- FreshRSS_Feed::KIND_*, 1.20.0
	`category` INTEGER DEFAULT 0,	-- 1.20.0
	`name` VARCHAR(191) NOT NULL,
	`website` VARCHAR(32768),
	`description` TEXT,
	`lastUpdate` BIGINT DEFAULT 0,
	`priority` TINYINT(2) NOT NULL DEFAULT 10,	-- Visibility, FreshRSS_Feed::PRIORITY_*
	`cache_priority` SMALLINT NOT NULL DEFAULT 10,	-- v1.32.0
	`pathEntries` VARCHAR(4096) DEFAULT NULL,
	`httpAuth` VARCHAR(1024) DEFAULT NULL,
	`error` BIGINT DEFAULT 0,	-- Date of the last error, or 0, v1.29.0
	`ttl` INT NOT NULL DEFAULT 0,	-- Refresh interval in seconds, 0 for the default of the user, negative when muted
	`attributes` TEXT,	-- v1.11.0
	`cache_nbEntries` INT DEFAULT 0,
	`cache_nbUnreads` INT DEFAULT 0,
	FOREIGN KEY (`category`) REFERENCES `category`(`id`) ON DELETE SET NULL ON UPDATE CASCADE
);
CREATE INDEX IF NOT EXISTS feed_name_index ON `feed`(`name`);
CREATE INDEX IF NOT EXISTS feed_priority_index ON `feed`(`priority`);
CREATE INDEX IF NOT EXISTS feed_cache_priority_index ON `feed`(`cache_priority`);	-- v1.32.0

CREATE TABLE IF NOT EXISTS `entry` (
	`id` BIGINT NOT NULL,
	`guid` VARCHAR(767) NOT NULL,
	`title` VARCHAR(8192) NOT NULL,
	`author` VARCHAR(1024),	-- Each author is preceded by a semicolon, e.g. ;Alice; Bob
	`content` TEXT,
	`link` VARCHAR(16383) NOT NULL,
	`date` BIGINT,
	`lastSeen` BIGINT DEFAULT 0,
	`lastModified` BIGINT,	-- v1.29.0
	`lastUserModified` BIGINT,	-- v1.28.0
	`hash` BINARY(16),	-- v1.1.1
	`is_read` BOOLEAN NOT NULL DEFAULT 0,
	`is_favorite` BOOLEAN NOT NULL DEFAULT 0,
	`id_feed` INTEGER,	-- 1.20.0
	`tags` VARCHAR(2048),	-- Tags given by the feed (unrelated to the table tag), e.g. #tag1 #tag2
	`attributes` TEXT,	-- v1.20.0
	PRIMARY KEY (`id`),
	FOREIGN KEY (`id_feed`) REFERENCES `feed`(`id`) ON DELETE CASCADE ON UPDATE CASCADE,
	UNIQUE (`id_feed`,`guid`)
);
CREATE INDEX IF NOT EXISTS entry_is_favorite_index ON `entry`(`is_favorite`);
CREATE INDEX IF NOT EXISTS entry_is_read_index ON `entry`(`is_read`);
CREATE INDEX IF NOT EXISTS entry_lastSeen_index ON `entry`(`lastSeen`);	-- //v1.1.1
CREATE INDEX IF NOT EXISTS entry_last_modified_index ON `entry` (`lastModified`);
CREATE INDEX IF NOT EXISTS entry_last_user_modified_index ON `entry` (`lastUserModified`);
CREATE INDEX IF NOT EXISTS entry_feed_read_index ON `entry`(`id_feed`,`is_read`);	-- v1.7

INSERT OR IGNORE INTO `category` (id, name) VALUES(1, 'Uncategorized');

CREATE TABLE IF NOT EXISTS `entrytmp` (	-- v1.7
	`id` BIGINT NOT NULL,
	`guid` VARCHAR(767) NOT NULL,
	`title` VARCHAR(8192) NOT NULL,
	`author` VARCHAR(1024),
	`content` TEXT,
	`link` VARCHAR(16383) NOT NULL,
	`date` BIGINT,
	`lastSeen` BIGINT DEFAULT 0,
	`hash` BINARY(16),
	`is_read` BOOLEAN NOT NULL DEFAULT 0,
	`is_favorite` BOOLEAN NOT NULL DEFAULT 0,
	`id_feed` INTEGER,	-- 1.20.0
	`tags` VARCHAR(2048),
	`attributes` TEXT,	-- v1.20.0
	PRIMARY KEY (`id`),
	FOREIGN KEY (`id_feed`) REFERENCES `feed`(`id`) ON DELETE CASCADE ON UPDATE CASCADE,
	UNIQUE (`id_feed`,`guid`)
);
CREATE INDEX IF NOT EXISTS entrytmp_date_index ON `entrytmp`(`date`);

CREATE TABLE IF NOT EXISTS `tag` (	-- v1.12
	`id` INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
	`name` VARCHAR(191) NOT NULL,
	`attributes` TEXT,
	UNIQUE (`name`)
);
CREATE TABLE IF NOT EXISTS `entrytag` (
	`id_tag` INTEGER,	-- 1.20.0
	`id_entry` BIGINT,
	PRIMARY KEY (`id_tag`,`id_entry`),
	FOREIGN KEY (`id_tag`) REFERENCES `tag` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
	FOREIGN KEY (`id_entry`) REFERENCES `entry` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
);
CREATE INDEX IF NOT EXISTS entrytag_id_entry_index ON `entrytag` (`id_entry`);
SQL;

$GLOBALS['ALTER_TABLE_ENTRY_LAST_USER_MODIFIED'] = <<<'SQL'
ALTER TABLE `entry` ADD COLUMN `lastUserModified` BIGINT;	-- 1.28.0
CREATE INDEX IF NOT EXISTS entry_last_user_modified_index ON `entry` (`lastUserModified`);
SQL;

$GLOBALS['ALTER_TABLE_ENTRY_LAST_MODIFIED'] = <<<'SQL'
ALTER TABLE `entry` ADD COLUMN `lastModified` BIGINT;	-- 1.29.0
CREATE INDEX IF NOT EXISTS entry_last_modified_index ON `entry` (`lastModified`);
SQL;

$GLOBALS['SQL_DROP_TABLES'] = <<<'SQL'
DROP TABLE IF EXISTS `entrytag`;
DROP TABLE IF EXISTS `tag`;
DROP TABLE IF EXISTS `entrytmp`;
DROP TABLE IF EXISTS `entry`;
DROP TABLE IF EXISTS `feed`;
DROP TABLE IF EXISTS `category`;
SQL;

$GLOBALS['SQL_UPDATE_MINOR'] = <<<'SQL'
SQL;
