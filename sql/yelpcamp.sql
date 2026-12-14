-- =====================================================================
-- YelpCamp - məlumat bazasının strukturu
-- Baza: yelpcamp (MariaDB / MySQL), kodlaşdırma utf8mb4 (ə, ş, ç... üçün)
--
-- Cədvəl adları TƏK haldadır (user, campground, review) - RedBeanPHP
-- belə gözləyir: R::dispense('campground') -> `campground` cədvəli,
-- əlaqə sütunu isə `<cədvəl>_id` olur (campground_id, user_id).
--
-- İşlətmək: phpMyAdmin -> yelpcamp -> SQL (və ya Import) və ya
--   C:\xampp\mysql\bin\mysql -uroot yelpcamp < sql\yelpcamp.sql
-- =====================================================================

SET NAMES utf8mb4;

-- Köhnə cədvəlləri sil (fayl təkrar işlədilə bilsin).
-- Sıra vacibdir: əvvəl başqasına bağlı olanlar silinir.
DROP TABLE IF EXISTS `amenity_campground`;
DROP TABLE IF EXISTS `review`;
DROP TABLE IF EXISTS `campground`;
DROP TABLE IF EXISTS `amenity`;
DROP TABLE IF EXISTS `user`;

-- ---------------------------------------------------------------------
-- 1) İstifadəçilər: "Daxil ol", "Qeydiyyat", kampı əlavə edən (johndoe),
--    rəy yazanlar (catluvr, bob)
-- ---------------------------------------------------------------------
CREATE TABLE `user` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username`   VARCHAR(50)  NOT NULL,              -- giriş adı (johndoe)
  `email`      VARCHAR(100) NOT NULL,              -- giriş email ilə də ola bilər
  `password`   VARCHAR(255) NOT NULL,              -- password_hash() ilə, açıq şifrə YOX
  `role`       ENUM('user','admin') NOT NULL DEFAULT 'user',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_username` (`username`),         -- eyni ad iki dəfə olmasın
  UNIQUE KEY `uniq_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 2) Kamplar (düşərgələr): ana səhifədəki kartlar + show səhifəsi
-- ---------------------------------------------------------------------
CREATE TABLE `campground` (
  `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id`      INT UNSIGNED NOT NULL,             -- kimi əlavə edib ("Əlavə etdi: johndoe")
  `title`        VARCHAR(150) NOT NULL,             -- "Göytəpə Meşəsi"
  `image`        VARCHAR(255) NOT NULL,             -- şəklin ünvanı / fayl adı
  `price`        DECIMAL(10,2) NOT NULL DEFAULT 0,  -- "123 AZN / Gecə" ($, $$, $$$ bundan hesablanır)
  `description`  TEXT NOT NULL,                     -- uzun təsvir
  `location`     VARCHAR(255) NOT NULL,             -- "Göytəpə Milli Parkı, Azərbaycan"
  `latitude`     DECIMAL(10,7) NULL,                -- xəritə üçün (41.2777768)
  `longitude`    DECIMAL(10,7) NULL,                -- xəritə üçün (48.0010892)
  `season_from`  TINYINT UNSIGNED NULL,             -- mövsüm: ay nömrəsi 1-12 (2 = Fevral)
  `season_to`    TINYINT UNSIGNED NULL,             -- (7 = İyul) -> "Fevral - İyul"
  `phone`        VARCHAR(30) NULL,                  -- "Əlaqə"
  `created_at`   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`   DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user` (`user_id`),
  KEY `idx_price` (`price`),                        -- "Qiymət: ucuzdan bahaya" sıralaması üçün
  CONSTRAINT `fk_campground_user` FOREIGN KEY (`user_id`)
    REFERENCES `user` (`id`) ON DELETE CASCADE      -- istifadəçi silinsə, kampları da silinir
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 3) Rəylər: ulduz (1-5) + mətn. "2 Rəy" və ulduz ortalaması buradan
--    hesablanır (COUNT, AVG) - ayrıca sütunda saxlamağa ehtiyac yoxdur.
-- ---------------------------------------------------------------------
CREATE TABLE `review` (
  `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `campground_id` INT UNSIGNED NOT NULL,            -- hansı kampa
  `user_id`       INT UNSIGNED NOT NULL,            -- kim yazıb
  `rating`        TINYINT UNSIGNED NOT NULL,        -- 1..5 ulduz
  `body`          TEXT NOT NULL,                    -- "Çox gözəl yerdir..."
  `created_at`    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,  -- "1 ay əvvəl"
  PRIMARY KEY (`id`),
  KEY `idx_campground` (`campground_id`),
  KEY `idx_user` (`user_id`),
  UNIQUE KEY `uniq_user_campground` (`user_id`, `campground_id`), -- bir nəfər bir kampa bir rəy
  CONSTRAINT `chk_rating` CHECK (`rating` BETWEEN 1 AND 5),
  CONSTRAINT `fk_review_campground` FOREIGN KEY (`campground_id`)
    REFERENCES `campground` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_review_user` FOREIGN KEY (`user_id`)
    REFERENCES `user` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 4) Rahatlıqlar (Wi-Fi, Tonqal yeri, Su təchizatı) - siyahı
-- ---------------------------------------------------------------------
CREATE TABLE `amenity` (
  `id`    INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(100) NOT NULL,
  `icon`  VARCHAR(50)  NULL,                        -- bootstrap ikonu: bi-wifi, bi-fire...
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_title` (`title`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 5) Kamp <-> rahatlıq əlaqəsi (çoxa-çox). Bir kampda çox rahatlıq,
--    bir rahatlıq çox kampda. RedBean adı: iki cədvəl adı əlifba sırası ilə.
-- ---------------------------------------------------------------------
CREATE TABLE `amenity_campground` (
  `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `amenity_id`    INT UNSIGNED NOT NULL,
  `campground_id` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_pair` (`amenity_id`, `campground_id`),
  KEY `idx_campground` (`campground_id`),
  CONSTRAINT `fk_ac_amenity` FOREIGN KEY (`amenity_id`)
    REFERENCES `amenity` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_ac_campground` FOREIGN KEY (`campground_id`)
    REFERENCES `campground` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================================
-- Nümunə məlumatlar (sınaq üçün). Hər 3 istifadəçinin şifrəsi: 123456
-- =====================================================================
INSERT INTO `user` (`id`, `username`, `email`, `password`, `role`) VALUES
  (1, 'johndoe', 'john@example.com', '$2y$10$./4kLeUouMmU90xLizqjK.HnpjaDaWBx8eWpKyw6Yj2AKGUFcIaLK', 'admin'),
  (2, 'catluvr', 'cat@example.com',  '$2y$10$./4kLeUouMmU90xLizqjK.HnpjaDaWBx8eWpKyw6Yj2AKGUFcIaLK', 'user'),
  (3, 'bob',     'bob@example.com',  '$2y$10$./4kLeUouMmU90xLizqjK.HnpjaDaWBx8eWpKyw6Yj2AKGUFcIaLK', 'user');

INSERT INTO `campground` (`id`, `user_id`, `title`, `image`, `price`, `description`, `location`,
                          `latitude`, `longitude`, `season_from`, `season_to`, `phone`) VALUES
  (1, 1, 'Göytəpə Meşəsi',
   'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&w=800&q=80',
   123.00, 'Möhtəşəm dağ mənzərəsi, təmiz hava və rahat çadır qurmaq üçün ideal şərait.',
   'Göytəpə Milli Parkı, Azərbaycan', 41.2777768, 48.0010892, 2, 7, '+994 50 123 45 67'),
  (2, 1, 'Şahdağ Düşərgəsi',
   'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&w=800&q=80',
   90.00, 'Dağların ətəyində, təbiətlə iç-içə sakit və rahat düşərgə ərazisi.',
   'Qusar, Azərbaycan', 41.2300000, 48.0500000, 5, 9, '+994 50 000 00 00'),
  (3, 2, 'Quba Meşə Evi',
   'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&w=800&q=80',
   35.00, 'Meşənin içində kiçik ev, tonqal yeri və bulaq suyu.',
   'Quba, Azərbaycan', 41.3600000, 48.5100000, 4, 10, NULL);

INSERT INTO `review` (`campground_id`, `user_id`, `rating`, `body`) VALUES
  (1, 2, 5, 'Çox gözəl yerdir, mənzərəsi hər şeyə dəyər. Tövsiyə edirəm!'),
  (1, 3, 4, 'Əla təcrübə oldu, hər şey çox səliqəli və təmiz idi.'),
  (2, 3, 3, 'Mənzərəsi çox gözəl idi, amma gecələr bir az soyuq olur.');

INSERT INTO `amenity` (`id`, `title`, `icon`) VALUES
  (1, 'Wi-Fi',        'bi-wifi'),
  (2, 'Tonqal yeri',  'bi-fire'),
  (3, 'Su təchizatı', 'bi-droplet');

INSERT INTO `amenity_campground` (`amenity_id`, `campground_id`) VALUES
  (1, 1), (2, 1), (3, 1),
  (2, 2),
  (2, 3), (3, 3);
