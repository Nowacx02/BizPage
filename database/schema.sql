SET NAMES utf8mb4;

CREATE TABLE uzytkownicy (
    id                   INT UNSIGNED NOT NULL AUTO_INCREMENT,
    email                VARCHAR(190) NOT NULL,
    imie_nazwisko        VARCHAR(120) NOT NULL,
    haslo_hash           VARCHAR(255) NOT NULL,
    aktywny              TINYINT(1)   NOT NULL DEFAULT 1,
    nieudane_logowania   INT          NOT NULL DEFAULT 0,
    zablokowany_do       DATETIME     NULL,
    ostatnie_logowanie   DATETIME     NULL,
    utworzono            DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_uzytkownicy_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
