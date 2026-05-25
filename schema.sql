-- Universal Cinemas — schema + sample seed data
-- Reconstructed from PHP queries (no surviving DB dump).
-- Import via phpMyAdmin or: mysql -u root -p wayang_laku < schema.sql

CREATE DATABASE IF NOT EXISTS `wayang_laku`
    DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `wayang_laku`;

-- ---------- pelanggan (users) ----------
DROP TABLE IF EXISTS `pelanggan`;
CREATE TABLE `pelanggan` (
    `emel`       VARCHAR(100) NOT NULL,
    `katalaluan` VARCHAR(32)  NOT NULL,         -- md5 hash
    `nama`       VARCHAR(100) NOT NULL,
    `notel`      VARCHAR(20)  NOT NULL,
    `peranan`    TINYINT      NOT NULL DEFAULT 2, -- 1=admin, 2=pengguna biasa
    PRIMARY KEY (`emel`)
) ENGINE=InnoDB;

-- ---------- wayang (movies) ----------
DROP TABLE IF EXISTS `wayang`;
CREATE TABLE `wayang` (
    `Kodwayang` VARCHAR(20)    NOT NULL,
    `Tajuk`     VARCHAR(150)   NOT NULL,
    `Rating`    VARCHAR(20)    NOT NULL,
    `Harga`     DECIMAL(10,2)  NOT NULL,
    `Gambar`    VARCHAR(255)   NOT NULL,
    PRIMARY KEY (`Kodwayang`)
) ENGINE=InnoDB;

-- ---------- tempahan (bookings) ----------
DROP TABLE IF EXISTS `tempahan`;
CREATE TABLE `tempahan` (
    `Kodtempahan` INT           NOT NULL,
    `Emel`        VARCHAR(100)  NOT NULL,
    `Kodwayang`   VARCHAR(20)   NOT NULL,
    `Tajuk`       VARCHAR(150)  NOT NULL,
    `Bilangan`    INT           NOT NULL,
    `Harga`       DECIMAL(10,2) NOT NULL,
    `Tarikh`      DATE          NOT NULL,
    PRIMARY KEY (`Kodtempahan`),
    KEY `fk_emel` (`Emel`),
    KEY `fk_kodwayang` (`Kodwayang`)
) ENGINE=InnoDB;

-- ---------- seed data ----------
-- admin password = "admin" ; user password = "user"
INSERT INTO `pelanggan` (`emel`, `katalaluan`, `nama`, `notel`, `peranan`) VALUES
('admin@universal.com', MD5('admin'), 'Admin Universal',  '0123456789', 1),
('user@universal.com',  MD5('user'),  'Pelanggan Demo',   '0198765432', 2);

INSERT INTO `wayang` (`Kodwayang`, `Tajuk`, `Rating`, `Harga`, `Gambar`) VALUES
('W001', 'Avengers: Endgame',    '5 Bintang', 15.00, 'images/avengers.jpg'),
('W002', 'Cyberpunk: Edgerunners','4 Bintang', 12.00, 'images/cyberpunk.jpg'),
('W003', 'Die Hard',              '4 Bintang', 10.00, 'images/die.png');

INSERT INTO `tempahan` (`Kodtempahan`, `Emel`, `Kodwayang`, `Tajuk`, `Bilangan`, `Harga`, `Tarikh`) VALUES
(1001, 'user@universal.com', 'W001', 'Avengers: Endgame',    2, 15.00, '2026-06-01'),
(1002, 'user@universal.com', 'W002', 'Cyberpunk: Edgerunners', 4, 12.00, '2026-06-08');
