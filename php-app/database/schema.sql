-- =============================================================================
--  PM SHRI Atal Utkrisht Government Inter College, Guptakashi
--  MySQL schema + seed data (MySQL 5.7+ / MariaDB 10.3+)
--
--  Import with:
--    mysql -u USER -p DBNAME < database/schema.sql
--  or through phpMyAdmin → Import.
--
--  Default admin login after import:
--    username: admin     password: Admin@123
--    username: editor    password: Editor@123
--  CHANGE BOTH PASSWORDS IMMEDIATELY AFTER DEPLOYMENT.
-- =============================================================================

SET NAMES utf8mb4;
SET time_zone = '+05:30';

CREATE DATABASE IF NOT EXISTS `pmshri_school`
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `pmshri_school`;

-- -----------------------------------------------------------------------------
-- Settings (key/value pairs editable without touching code)
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `settings`;
CREATE TABLE `settings` (
  `id`     INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `skey`   VARCHAR(80)  NOT NULL,
  `svalue` TEXT         NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_settings_key` (`skey`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `settings` (`skey`, `svalue`) VALUES
  ('address',  'Guptakashi, Rudraprayag, Uttarakhand — 246439'),
  ('phone',    '+91 1364 234 567'),
  ('mobile',   '+91 94100 00000'),
  ('email',    'office@pmshriguptakashi.edu.in'),
  ('hours',    'Monday – Saturday, 8:00 AM – 2:30 PM'),
  ('facebook', 'https://www.facebook.com/'),
  ('youtube',  'https://www.youtube.com/'),
  ('admission_open', '1'),
  ('admission_note', 'Class VI admission for session 2026–27 is open. Last date: 20 December 2026.');

-- -----------------------------------------------------------------------------
-- Admin users
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `admins`;
CREATE TABLE `admins` (
  `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`          VARCHAR(120) NOT NULL,
  `username`      VARCHAR(60)  NOT NULL,
  `email`         VARCHAR(150) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role`          ENUM('admin','editor') NOT NULL DEFAULT 'editor',
  `is_active`     TINYINT(1)   NOT NULL DEFAULT 1,
  `last_login`    DATETIME     NULL,
  `created_at`    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_admins_username` (`username`),
  UNIQUE KEY `uq_admins_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- password: Admin@123
INSERT INTO `admins` (`name`, `username`, `email`, `password_hash`, `role`) VALUES
  ('School Administrator', 'admin', 'admin@pmshriguptakashi.edu.in',
   '$2b$10$jf414K1Vd.2Y1U4s0mG12O3zLg0SRKkrqy00sEvudmA9hfYANJ.ae', 'admin');

-- password: Editor@123
INSERT INTO `admins` (`name`, `username`, `email`, `password_hash`, `role`) VALUES
  ('Office Editor', 'editor', 'office@pmshriguptakashi.edu.in',
   '$2b$10$/viaaqW5uI0V0q8d5zHGlOVu9ixX.oYkILFMGTmS9oG3wTw2UWXce', 'editor');

-- -----------------------------------------------------------------------------
-- News
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `news`;
CREATE TABLE `news` (
  `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title`        VARCHAR(220) NOT NULL,
  `slug`         VARCHAR(240) NOT NULL,
  `category`     VARCHAR(60)  NOT NULL DEFAULT 'Notice',
  `excerpt`      VARCHAR(320) NULL,
  `body`         MEDIUMTEXT   NOT NULL,
  `image`        VARCHAR(255) NULL,
  `status`       ENUM('published','draft') NOT NULL DEFAULT 'published',
  `published_at` DATE         NOT NULL,
  `created_at`   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_news_slug` (`slug`),
  KEY `idx_news_status_date` (`status`, `published_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `news` (`title`, `slug`, `category`, `excerpt`, `body`, `image`, `status`, `published_at`) VALUES
('Annual Sports Meet 2026 to be held on 12–13 December', 'annual-sports-meet-2026', 'Events',
 'Track events, kabaddi, kho-kho and volleyball competitions will be held over two days, with an inter-house championship trophy for the winning house.',
 'The Annual Sports Meet of PM SHRI Atal Utkrisht Government Inter College, Guptakashi will be held on 12 and 13 December 2026 on the school playground. Students from all four houses — Atal, Kalam, Tagore and Gandhi — will compete for the inter-house championship trophy.\n\nEvents include 100 m, 200 m and relay races, long jump, high jump, kabaddi, kho-kho, volleyball and a march-past. A yoga demonstration by Class VI and VII students will open the meet on the first morning.\n\nParents and guardians are cordially invited to attend. Class teachers will circulate the participation list by 5 December; students are advised to report to the sports in-charge with their house T-shirts.',
 'assets/img/activity.jpg', 'published', '2026-11-18'),

('Class X and XII board results improve for the third year', 'board-results-2026', 'Achievement',
 '98% of students cleared the UBSE board examination this year, with fourteen students scoring above 90% and three securing positions in the district merit list.',
 'Students of PM SHRI Atal Utkrisht Government Inter College, Guptakashi have recorded a 98 percent pass rate in the Uttarakhand Board examinations for the session 2025–26. Fourteen students scored above 90 percent and three students secured places in the district merit list.\n\nThe principal attributed the result to continuous assessment classes, evening doubt-clearing sessions and the school’s PM SHRI smart classroom programme, which allowed teachers to revise lessons with digital content.\n\nThe school management committee congratulated the students, teachers and parents, and reaffirmed its plan to expand the science stream laboratory hours in the coming session.',
 'assets/img/smart-class.jpg', 'published', '2026-05-26'),

('PM SHRI smart classroom programme expands to all sections', 'smart-classroom-programme', 'Facilities',
 'Six interactive panels and a digital content library are now available for every section from Class VI to XII, covering science, mathematics and social science.',
 'Under the PM SHRI scheme, the school has installed six interactive flat panels across its academic block. Every section from Class VI to XII now has at least four digital periods a week.\n\nA curated content library mapped to the UBSE syllabus covers science experiments, mathematics visualisations, map work and English language labs. Teachers received a three-day training workshop on integrating the panels with their lesson plans.\n\nThe ICT lab has also been upgraded with ten additional computer systems, taking the total to twenty-four working stations for practical and vocational sessions.',
 'assets/img/hero-campus.jpg', 'published', '2026-09-14'),

('Van Mahotsav: 300 saplings planted on campus', 'van-mahotsav-plantation', 'Events',
 'The eco-club, in partnership with the forest department nursery, planted deodar, oak and rhododendron saplings along the school boundary.',
 'The eco-club of the school observed Van Mahotsav with a plantation drive on the campus boundary. Three hundred saplings of deodar, banj oak and rhododendron were planted with support from the forest department nursery at Guptakashi.\n\nEach section has adopted a patch of ten saplings and will maintain a watering roster through the year. Students also prepared a wall magazine on the theme of Himalayan biodiversity.\n\nThe eco-club coordinator said the saplings will be geo-tagged and their survival recorded every quarter as part of the school’s green campus report.',
 'assets/img/activity.jpg', 'published', '2026-07-22');

-- -----------------------------------------------------------------------------
-- Notices (scrolling ticker + notice board)
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `notices`;
CREATE TABLE `notices` (
  `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title`        VARCHAR(260) NOT NULL,
  `category`     VARCHAR(60)  NOT NULL DEFAULT 'Notice',
  `publish_date` DATE         NOT NULL,
  `is_active`    TINYINT(1)   NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `idx_notices_active_date` (`is_active`, `publish_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `notices` (`title`, `category`, `publish_date`, `is_active`) VALUES
('Admission open for Class VI (Session 2026–27) — last date 20 December 2026.', 'Admission', '2026-11-28', 1),
('Half-yearly examination time table for Classes VI–XII released.', 'Examination', '2026-11-24', 1),
('Annual Sports Meet 2026 scheduled on 12–13 December at the school ground.', 'Event', '2026-11-18', 1),
('Special assembly for National Education Day — parents are welcome.', 'Notice', '2026-11-11', 1),
('PM SHRI ICT lab upgraded with 10 new computer systems.', 'Facility', '2026-11-05', 1);

-- -----------------------------------------------------------------------------
-- Events
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `events`;
CREATE TABLE `events` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title`       VARCHAR(220) NOT NULL,
  `event_date`  DATE         NOT NULL,
  `event_time`  VARCHAR(80)  NULL,
  `venue`       VARCHAR(160) NULL,
  `description` TEXT         NULL,
  `is_active`   TINYINT(1)   NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `idx_events_date` (`event_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `events` (`title`, `event_date`, `event_time`, `venue`, `description`, `is_active`) VALUES
('Annual Sports Meet 2026', '2026-12-12', '9:00 AM onwards', 'School Playground', 'Two days of athletics, kabaddi, kho-kho and volleyball, ending with the inter-house championship and prize distribution.', 1),
('Annual Function & Cultural Evening', '2026-12-22', '4:00 PM – 8:00 PM', 'School Auditorium Ground', 'Folk dance of Garhwal, a Hindi play, choir performances and the academic prize distribution ceremony.', 1),
('Republic Day Celebration', '2027-01-26', '8:00 AM', 'School Courtyard', 'Flag hoisting by the chief guest, march-past by the scout and guide wing, followed by a cultural programme.', 1),
('Science & Mathematics Exhibition', '2027-02-06', '10:00 AM – 3:00 PM', 'Science Block', 'Working models and experiments prepared by students of Classes VIII to XII, judged by faculty from a nearby degree college.', 1),
('Career Guidance Workshop for Class XII', '2027-02-18', '11:00 AM', 'Smart Classroom 1', 'A session on competitive examinations, scholarships and vocational pathways for students of the science and arts streams.', 1);

-- -----------------------------------------------------------------------------
-- Achievements
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `achievements`;
CREATE TABLE `achievements` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `year`        SMALLINT UNSIGNED NOT NULL,
  `title`       VARCHAR(220) NOT NULL,
  `description` TEXT NULL,
  `is_active`   TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `idx_ach_year` (`year`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `achievements` (`year`, `title`, `description`, `is_active`) VALUES
(2026, 'District Level Kabaddi Champions', 'Senior boys team won the Rudraprayag district kabaddi championship and qualified for the state-level meet.', 1),
(2026, 'Three Positions in UBSE District Merit List', 'Students of Class X and XII secured places in the district merit list, with a best score of 94.6 percent.', 1),
(2025, 'State Level Science Exhibition — Second Prize', 'A working model on spring water conservation for hill villages won second prize at the Uttarakhand state science exhibition.', 1),
(2025, 'Swachh Vidyalaya Puraskar — District Recognition', 'Recognised for water conservation, waste segregation and toilets maintained to standard throughout the year.', 1),
(2024, 'Bal Vaigyanik Pratiyogita Winners', 'Two junior teams placed in the top five at the regional Bal Vaigyanik competition held at Srinagar, Garhwal.', 1),
(2024, 'Best Eco-Club Award, Rudraprayag', 'The school eco-club was awarded for a year-long plantation, water audit and cleanliness campaign.', 1);

-- -----------------------------------------------------------------------------
-- Facilities
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `facilities`;
CREATE TABLE `facilities` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title`       VARCHAR(160) NOT NULL,
  `icon`        VARCHAR(40)  NOT NULL DEFAULT 'monitor',
  `description` TEXT NULL,
  `sort_order`  INT NOT NULL DEFAULT 0,
  `is_active`   TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `facilities` (`title`, `icon`, `description`, `sort_order`, `is_active`) VALUES
('PM SHRI Smart Classrooms', 'monitor', 'Six interactive panels with syllabus-mapped digital content for every section from Class VI to XII.', 1, 1),
('Science Laboratories', 'flask', 'Separate physics, chemistry and biology labs with apparatus and safety equipment for board practicals.', 2, 1),
('ICT & Computer Lab', 'laptop', 'Twenty-four working stations with broadband connectivity and a digital literacy curriculum.', 3, 1),
('Library & Reading Room', 'book', 'Over 6,000 titles in Hindi and English, reference material for competitive exams and daily newspapers.', 4, 1),
('Sports Ground & Yoga', 'trophy', 'Playground for kabaddi, kho-kho, volleyball and athletics, plus a covered space for yoga sessions.', 5, 1),
('Safe Drinking Water', 'droplet', 'RO purified drinking water points on every floor, tested and logged every month.', 6, 1),
('Health & Sanitation', 'shield', 'Separate toilets for girls and boys, sanitary napkin vending, first-aid room and periodic health camps.', 7, 1),
('Mid-Day Meal Kitchen', 'utensils', 'Hygienic kitchen with a daily menu, tasting register and community monitoring of meals served.', 8, 1),
('Accessibility & Transport', 'bus', 'Ramp access, handrails and a school bus route connecting nearby villages of the Kedarnath valley.', 9, 1),
('Girls’ Common Room', 'users', 'A dedicated rest room with counselling space and a female teacher on duty during school hours.', 10, 1),
('Vocational & Skill Lab', 'bulb', 'Introductory skill modules in information technology and retail under the NSQF framework.', 11, 1),
('Safety & CCTV', 'camera', 'Campus-wide CCTV coverage, visitor register at the gate and a grievance box in the corridor.', 12, 1);

-- -----------------------------------------------------------------------------
-- Gallery
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `gallery`;
CREATE TABLE `gallery` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title`      VARCHAR(200) NOT NULL,
  `image`      VARCHAR(255) NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_active`  TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `gallery` (`title`, `image`, `sort_order`, `is_active`) VALUES
('Main academic block in the morning', 'assets/img/hero-campus.jpg', 1, 1),
('Smart classroom session, Class IX', 'assets/img/smart-class.jpg', 2, 1),
('Kabaddi practice on the school ground', 'assets/img/activity.jpg', 3, 1);

-- -----------------------------------------------------------------------------
-- Downloads
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `downloads`;
CREATE TABLE `downloads` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title`      VARCHAR(200) NOT NULL,
  `filepath`   VARCHAR(255) NOT NULL,
  `filetype`   VARCHAR(12)  NOT NULL DEFAULT 'PDF',
  `filesize`   VARCHAR(20)  NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `is_active`  TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `downloads` (`title`, `filepath`, `filetype`, `filesize`, `sort_order`, `is_active`) VALUES
('Admission Form 2026–27 (Class VI)', 'assets/downloads/admission-form-2026-27.pdf', 'PDF', '180 KB', 1, 1),
('Half-Yearly Examination Time Table', 'assets/downloads/half-yearly-time-table.pdf', 'PDF', '96 KB', 2, 1),
('School Calendar & Holiday List 2026', 'assets/downloads/school-calendar-2026.pdf', 'PDF', '140 KB', 3, 1),
('Syllabus — Classes VI to XII (UBSE)', 'assets/downloads/syllabus-classes-6-12.pdf', 'PDF', '1.2 MB', 4, 1);

-- -----------------------------------------------------------------------------
-- Contact form messages
-- -----------------------------------------------------------------------------
DROP TABLE IF EXISTS `messages`;
CREATE TABLE `messages` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`       VARCHAR(120) NOT NULL,
  `phone`      VARCHAR(20)  NOT NULL,
  `email`      VARCHAR(150) NULL,
  `subject`    VARCHAR(120) NOT NULL,
  `message`    TEXT         NOT NULL,
  `is_read`    TINYINT(1)   NOT NULL DEFAULT 0,
  `created_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_messages_read` (`is_read`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `messages` (`name`, `phone`, `email`, `subject`, `message`, `is_read`, `created_at`) VALUES
('Sunita Bisht', '9876543210', 'sunita.bisht@example.com', 'Admission enquiry',
 'Namaste, my daughter is studying in Class V at a school in Ukhimath. We want to admit her to Class VI here for the 2026–27 session. Could you please tell me the last date and whether the school bus stops at the Ukhimath road?', 0, '2026-11-29 10:42:00'),
('Mohan Singh Rawat', '9812345678', NULL, 'Transfer certificate',
 'I need the transfer certificate for my son who studied in Class VIII last year. I will come to the office on Saturday. Please let me know which documents I should bring.', 1, '2026-11-25 15:10:00');
