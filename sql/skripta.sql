CREATE DATABASE videoteka_filmovi
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

CREATE USER 'film1'@'localhost'
IDENTIFIED BY 'password1';


GRANT ALL PRIVILEGES
ON videoteka_filmovi.*
TO 'film1'@'localhost';

FLUSH PRIVILEGES;

use videoteka_filmovi;

CREATE TABLE korisnici (
    id_korisnik INT AUTO_INCREMENT PRIMARY KEY,

    ime VARCHAR(50) NOT NULL,
    prezime VARCHAR(50) NOT NULL,

    email VARCHAR(255) NOT NULL UNIQUE,

    lozinka_hash VARCHAR(255) NOT NULL,

    uloga ENUM('admin','user') NOT NULL DEFAULT 'user',

    status TINYINT(1) NOT NULL DEFAULT 0,

    datum_registracije DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    zadnja_prijava DATETIME NULL
);

CREATE TABLE aktivacija (
    id_aktivacija INT AUTO_INCREMENT PRIMARY KEY,

    id_korisnik INT NOT NULL,

    aktivacijski_kod VARCHAR(100) NOT NULL UNIQUE,

    datum_kreiranja DATETIME NOT NULL,

    datum_aktivacije DATETIME NULL,

    iskoristen TINYINT(1) NOT NULL DEFAULT 0,

    CONSTRAINT fk_aktivacija_korisnik
        FOREIGN KEY (id_korisnik)
        REFERENCES korisnici(id_korisnik)
        ON DELETE CASCADE
);

CREATE TABLE zemlje (
    id_zemlja INT AUTO_INCREMENT PRIMARY KEY,

    naziv VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE reziseri (
    id_reziser INT AUTO_INCREMENT PRIMARY KEY,

    ime_prezime VARCHAR(150) NOT NULL
);

CREATE TABLE zanrovi (
    id_zanr INT AUTO_INCREMENT PRIMARY KEY,

    naziv VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE filmovi (
    id_film INT AUTO_INCREMENT PRIMARY KEY,

    naslov VARCHAR(255) NOT NULL,

    godina SMALLINT NOT NULL,

    trajanje SMALLINT NOT NULL,

    opis TEXT NULL,

    slika VARCHAR(255) NULL,

    id_zemlja INT NOT NULL,

    id_reziser INT NOT NULL,

    datum_unosa DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    aktivan TINYINT(1) NOT NULL DEFAULT 1,

    CONSTRAINT fk_film_zemlja
        FOREIGN KEY (id_zemlja)
        REFERENCES zemlje(id_zemlja),

    CONSTRAINT fk_film_reziser
        FOREIGN KEY (id_reziser)
        REFERENCES reziseri(id_reziser)
);

CREATE TABLE film_zanr (
    id_film INT NOT NULL,
    id_zanr INT NOT NULL,

    PRIMARY KEY(id_film,id_zanr),

    CONSTRAINT fk_fz_film
        FOREIGN KEY(id_film)
        REFERENCES filmovi(id_film)
        ON DELETE CASCADE,

    CONSTRAINT fk_fz_zanr
        FOREIGN KEY(id_zanr)
        REFERENCES zanrovi(id_zanr)
);


CREATE TABLE videoteka (
    id_videoteka INT AUTO_INCREMENT PRIMARY KEY,

    id_korisnik INT NOT NULL,

    id_film INT NOT NULL,

    datum_dodavanja DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_videoteka_korisnik
        FOREIGN KEY(id_korisnik)
        REFERENCES korisnici(id_korisnik)
        ON DELETE CASCADE,

    CONSTRAINT fk_videoteka_film
        FOREIGN KEY(id_film)
        REFERENCES filmovi(id_film)
        ON DELETE CASCADE,

    UNIQUE(id_korisnik,id_film)
);


CREATE TABLE ocjene (
    id_ocjena INT AUTO_INCREMENT PRIMARY KEY,

    id_film INT NOT NULL,

    id_korisnik INT NOT NULL,

    ocjena DECIMAL(3,1) NOT NULL,

    datum_ocjene DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_ocjena_film
        FOREIGN KEY(id_film)
        REFERENCES filmovi(id_film)
        ON DELETE CASCADE,

    CONSTRAINT fk_ocjena_korisnik
        FOREIGN KEY(id_korisnik)
        REFERENCES korisnici(id_korisnik)
        ON DELETE CASCADE,

    UNIQUE(id_film,id_korisnik)
);

-- punjenje podataka

INSERT INTO zemlje (naziv) VALUES
('USA'),
('UK'),
('Italy'),
('Japan'),
('Brazil'),
('France'),
('Poland'),
('South Korea'),
('New Zealand');

INSERT INTO zanrovi (naziv) VALUES
('Drama'),
('Crime'),
('Action'),
('Adventure'),
('Biography'),
('Comedy'),
('Sci-Fi'),
('Western'),
('War'),
('Thriller'),
('Animation'),
('Mystery'),
('Horror');

INSERT INTO reziseri (ime_prezime) VALUES
('Frank Darabont'),
('Francis Ford Coppola'),
('Christopher Nolan'),
('Steven Spielberg'),
('Sidney Lumet'),
('Quentin Tarantino'),
('Peter Jackson'),
('Sergio Leone'),
('David Fincher'),
('Lana Wachowski'),
('Martin Scorsese'),
('Milos Forman'),
('Akira Kurosawa'),
('Jonathan Demme'),
('Fernando Meirelles'),
('Roberto Benigni'),
('Bong Joon Ho'),
('George Lucas'),
('James Cameron'),
('Robert Zemeckis'),
('Roman Polanski'),
('Alfred Hitchcock'),
('Ridley Scott'),
('Roger Allers');

INSERT INTO filmovi
(naslov,godina,trajanje,id_zemlja,id_reziser)
VALUES

('The Shawshank Redemption',1994,142,1,1),
('The Godfather',1972,175,1,2),
('The Dark Knight',2008,152,2,3),
('Schindler''s List',1993,195,1,4),
('12 Angry Men',1957,96,1,5),
('Pulp Fiction',1994,154,1,6),
('The Lord of the Rings: The Return of the King',2003,201,9,7),
('Il Buono, il Brutto, il Cattivo',1966,161,3,8),
('Fight Club',1999,139,1,9),
('Inception',2010,148,1,3),

('The Matrix',1999,136,1,10),
('Goodfellas',1990,145,1,11),
('One Flew Over the Cuckoo''s Nest',1975,133,1,12),
('Seven Samurai',1954,207,4,13),
('Se7en',1995,127,1,9),
('The Silence of the Lambs',1991,118,1,14),
('City of God',2002,130,5,15),
('Life Is Beautiful',1997,116,3,16),
('Interstellar',2014,169,1,3),
('Saving Private Ryan',1998,169,1,4),

('Parasite',2019,132,8,17),
('The Green Mile',1999,189,1,1),
('Star Wars: Episode IV - A New Hope',1977,121,1,18),
('Terminator 2: Judgment Day',1991,137,1,19),
('Back to the Future',1985,116,1,20),
('The Pianist',2002,150,6,21),
('Psycho',1960,109,1,22),
('Gladiator',2000,155,1,23),
('The Lion King',1994,88,1,24),
('The Departed',2006,151,1,11);

INSERT INTO film_zanr VALUES
(1,1),

(2,2),(2,1),

(3,3),(3,2),

(4,5),(4,1),

(5,2),(5,1),

(6,2),(6,1),

(7,3),(7,4),

(8,8),

(9,1),

(10,3),(10,4),

(11,3),(11,7),

(12,5),(12,2),

(13,1),

(14,3),(14,1),

(15,2),(15,1),

(16,2),(16,1),

(17,2),(17,1),

(18,6),(18,1),

(19,4),(19,1),

(20,1),(20,9),

(21,1),(21,10),

(22,2),(22,1),

(23,3),(23,4),

(24,3),(24,7),

(25,4),(25,6),

(26,5),(26,1),

(27,13),(27,12),

(28,3),(28,4),

(29,11),(29,4),

(30,2),(30,1);

DELETE FROM korisnici;

ALTER TABLE korisnici AUTO_INCREMENT = 1;


INSERT INTO korisnici
(
    ime,
    prezime,
    email,
    lozinka_hash,
    uloga,
    status
)
VALUES
(
    'Admin',
    'Administrator',
    'admin@videoteka.hr',
    '$2y$10$zvGB3Hpw/9O7LM3f2qvFcOvxeDdN5eGkpLU9ZFw9Lud87dxcYFHjK',
    'admin',
    1
);

INSERT INTO korisnici
(
    ime,
    prezime,
    email,
    lozinka_hash,
    uloga,
    status
)
VALUES
('Marko','Marić','marko@test.hr','$2y$10$zvGB3Hpw/9O7LM3f2qvFcOvxeDdN5eGkpLU9ZFw9Lud87dxcYFHjK','user',1),
('Ivana','Ivić','ivana@test.hr','$2y$10$zvGB3Hpw/9O7LM3f2qvFcOvxeDdN5eGkpLU9ZFw9Lud87dxcYFHjK','user',1),
('Pero','Perić','pero@test.hr','$2y$10$zvGB3Hpw/9O7LM3f2qvFcOvxeDdN5eGkpLU9ZFw9Lud87dxcYFHjK','user',1),
('Ana','Anić','ana@test.hr','$2y$10$zvGB3Hpw/9O7LM3f2qvFcOvxeDdN5eGkpLU9ZFw9Lud87dxcYFHjK','user',1),
('Ivan','Horvat','ivan@test.hr','$2y$10$zvGB3Hpw/9O7LM3f2qvFcOvxeDdN5eGkpLU9ZFw9Lud87dxcYFHjK','user',1),
('Maja','Kovač','maja@test.hr','$2y$10$zvGB3Hpw/9O7LM3f2qvFcOvxeDdN5eGkpLU9ZFw9Lud87dxcYFHjK','user',1),
('Petra','Novak','petra@test.hr','$2y$10$zvGB3Hpw/9O7LM3f2qvFcOvxeDdN5eGkpLU9ZFw9Lud87dxcYFHjK','user',1),
('Tomislav','Babić','tomislav@test.hr','$2y$10$zvGB3Hpw/9O7LM3f2qvFcOvxeDdN5eGkpLU9ZFw9Lud87dxcYFHjK','user',1),
('Luka','Jurić','luka@test.hr','$2y$10$zvGB3Hpw/9O7LM3f2qvFcOvxeDdN5eGkpLU9ZFw9Lud87dxcYFHjK','user',1),
('Sara','Božić','sara@test.hr','$2y$10$zvGB3Hpw/9O7LM3f2qvFcOvxeDdN5eGkpLU9ZFw9Lud87dxcYFHjK','user',1);

-- ocjene

INSERT INTO ocjene (id_film,id_korisnik,ocjena) VALUES
(1,1,9.0),
(1,2,9.5),
(1,3,9.0),
(1,4,9.5),
(1,5,9.0),
(1,6,9.5),
(1,7,9.0),
(1,8,9.5),
(1,9,9.0),
(1,10,9.5);

INSERT INTO ocjene (id_film,id_korisnik,ocjena) VALUES
(2,1,9.0),
(2,2,9.0),
(2,3,9.5),
(2,4,9.0),
(2,5,9.5),
(2,6,9.0),
(2,7,9.5),
(2,8,9.0),
(2,9,9.5),
(2,10,9.0);

INSERT INTO ocjene (id_film,id_korisnik,ocjena) VALUES
(3,1,9.0),
(3,2,9.0),
(3,3,9.0),
(3,4,9.5),
(3,5,9.0),
(3,6,9.0),
(3,7,9.0),
(3,8,8.5),
(3,9,9.0),
(3,10,9.0);

INSERT INTO ocjene (id_film,id_korisnik,ocjena) VALUES
(4,1,9.0),
(4,2,9.5),
(4,3,9.0),
(4,4,9.0),
(4,5,9.0),
(4,6,8.5),
(4,7,9.0),
(4,8,9.0),
(4,9,9.0),
(4,10,9.0);

INSERT INTO ocjene (id_film,id_korisnik,ocjena) VALUES
(5,1,9.0),
(5,2,9.0),
(5,3,9.5),
(5,4,9.0),
(5,5,8.5),
(5,6,9.0),
(5,7,9.0),
(5,8,9.0),
(5,9,9.0),
(5,10,9.0);

INSERT INTO ocjene (id_film,id_korisnik,ocjena) VALUES
(6,1,9.0),
(6,2,9.0),
(6,3,8.5),
(6,4,9.0),
(6,5,9.0),
(6,6,9.0),
(6,7,8.5),
(6,8,9.0),
(6,9,9.0),
(6,10,9.0);

INSERT INTO ocjene (id_film,id_korisnik,ocjena) VALUES
(7,1,9.0),
(7,2,9.5),
(7,3,9.0),
(7,4,9.0),
(7,5,9.0),
(7,6,9.0),
(7,7,9.0),
(7,8,8.5),
(7,9,9.0),
(7,10,9.0);

-- idućih 5
INSERT INTO ocjene (id_film,id_korisnik,ocjena) VALUES
(8,1,9.0),
(8,2,9.0),
(8,3,8.5),
(8,4,9.0),
(8,5,8.5),
(8,6,9.0),
(8,7,9.0),
(8,8,8.5),
(8,9,9.0),
(8,10,8.5);

INSERT INTO ocjene (id_film,id_korisnik,ocjena) VALUES
(9,1,9.0),
(9,2,8.5),
(9,3,9.0),
(9,4,9.0),
(9,5,8.5),
(9,6,9.0),
(9,7,9.0),
(9,8,8.5),
(9,9,9.0),
(9,10,8.5);

INSERT INTO ocjene (id_film,id_korisnik,ocjena) VALUES
(10,1,9.0),
(10,2,9.0),
(10,3,8.5),
(10,4,9.0),
(10,5,8.5),
(10,6,9.0),
(10,7,9.0),
(10,8,8.5),
(10,9,9.0),
(10,10,8.5);

INSERT INTO ocjene (id_film,id_korisnik,ocjena) VALUES
(11,1,9.0),
(11,2,8.5),
(11,3,9.0),
(11,4,8.5),
(11,5,9.0),
(11,6,8.5),
(11,7,9.0),
(11,8,8.5),
(11,9,9.0),
(11,10,8.5);

INSERT INTO ocjene (id_film,id_korisnik,ocjena) VALUES
(12,1,9.0),
(12,2,8.5),
(12,3,9.0),
(12,4,8.5),
(12,5,9.0),
(12,6,8.5),
(12,7,9.0),
(12,8,8.5),
(12,9,9.0),
(12,10,8.5);

-- idućih 5

INSERT INTO ocjene (id_film,id_korisnik,ocjena) VALUES
(13,1,9.0),
(13,2,8.5),
(13,3,9.0),
(13,4,8.5),
(13,5,9.0),
(13,6,8.5),
(13,7,9.0),
(13,8,8.5),
(13,9,9.0),
(13,10,8.5);


INSERT INTO ocjene (id_film,id_korisnik,ocjena) VALUES
(14,1,8.5),
(14,2,8.5),
(14,3,9.0),
(14,4,8.5),
(14,5,8.5),
(14,6,9.0),
(14,7,8.5),
(14,8,8.5),
(14,9,9.0),
(14,10,8.5);

INSERT INTO ocjene (id_film,id_korisnik,ocjena) VALUES
(15,1,8.5),
(15,2,9.0),
(15,3,8.5),
(15,4,8.5),
(15,5,9.0),
(15,6,8.5),
(15,7,8.5),
(15,8,9.0),
(15,9,8.5),
(15,10,8.5);

INSERT INTO ocjene (id_film,id_korisnik,ocjena) VALUES
(16,1,8.5),
(16,2,8.5),
(16,3,9.0),
(16,4,8.5),
(16,5,8.5),
(16,6,9.0),
(16,7,8.5),
(16,8,8.5),
(16,9,9.0),
(16,10,8.5);

INSERT INTO ocjene (id_film,id_korisnik,ocjena) VALUES
(17,1,8.5),
(17,2,9.0),
(17,3,8.5),
(17,4,8.5),
(17,5,9.0),
(17,6,8.5),
(17,7,8.5),
(17,8,9.0),
(17,9,8.5),
(17,10,8.5);

-- idućih 5

INSERT INTO ocjene (id_film,id_korisnik,ocjena) VALUES
(18,1,8.5),
(18,2,9.0),
(18,3,8.5),
(18,4,8.5),
(18,5,9.0),
(18,6,8.5),
(18,7,8.5),
(18,8,9.0),
(18,9,8.5),
(18,10,8.5);

INSERT INTO ocjene (id_film,id_korisnik,ocjena) VALUES
(19,1,9.0),
(19,2,8.5),
(19,3,9.0),
(19,4,8.5),
(19,5,9.0),
(19,6,8.5),
(19,7,9.0),
(19,8,8.5),
(19,9,9.0),
(19,10,8.5);

INSERT INTO ocjene (id_film,id_korisnik,ocjena) VALUES
(20,1,8.5),
(20,2,8.5),
(20,3,9.0),
(20,4,8.5),
(20,5,8.5),
(20,6,9.0),
(20,7,8.5),
(20,8,8.5),
(20,9,9.0),
(20,10,8.5);

INSERT INTO ocjene (id_film,id_korisnik,ocjena) VALUES
(21,1,8.5),
(21,2,8.5),
(21,3,8.5),
(21,4,8.5),
(21,5,8.5),
(21,6,8.5),
(21,7,8.5),
(21,8,8.5),
(21,9,8.5),
(21,10,8.5);

INSERT INTO ocjene (id_film,id_korisnik,ocjena) VALUES
(22,1,8.5),
(22,2,9.0),
(22,3,8.5),
(22,4,8.5),
(22,5,9.0),
(22,6,8.5),
(22,7,8.5),
(22,8,9.0),
(22,9,8.5),
(22,10,8.5);

-- posljednjih 8


INSERT INTO ocjene (id_film,id_korisnik,ocjena) VALUES
(23,1,8.5),
(23,2,8.5),
(23,3,9.0),
(23,4,8.5),
(23,5,8.5),
(23,6,9.0),
(23,7,8.5),
(23,8,8.5),
(23,9,9.0),
(23,10,8.5);

INSERT INTO ocjene (id_film,id_korisnik,ocjena) VALUES
(24,1,8.5),
(24,2,9.0),
(24,3,8.5),
(24,4,8.5),
(24,5,9.0),
(24,6,8.5),
(24,7,8.5),
(24,8,9.0),
(24,9,8.5),
(24,10,8.5);

INSERT INTO ocjene (id_film,id_korisnik,ocjena) VALUES
(25,1,8.5),
(25,2,8.5),
(25,3,8.5),
(25,4,8.5),
(25,5,8.5),
(25,6,8.5),
(25,7,8.5),
(25,8,8.5),
(25,9,8.5),
(25,10,8.5);


INSERT INTO ocjene (id_film,id_korisnik,ocjena) VALUES
(26,1,8.5),
(26,2,8.5),
(26,3,8.5),
(26,4,8.5),
(26,5,8.5),
(26,6,8.5),
(26,7,8.5),
(26,8,8.5),
(26,9,8.5),
(26,10,8.5);


INSERT INTO ocjene (id_film,id_korisnik,ocjena) VALUES
(27,1,8.5),
(27,2,8.5),
(27,3,8.5),
(27,4,8.5),
(27,5,8.5),
(27,6,8.5),
(27,7,8.5),
(27,8,8.5),
(27,9,8.5),
(27,10,8.5);

INSERT INTO ocjene (id_film,id_korisnik,ocjena) VALUES
(28,1,8.5),
(28,2,8.5),
(28,3,8.5),
(28,4,8.5),
(28,5,8.5),
(28,6,8.5),
(28,7,8.5),
(28,8,8.5),
(28,9,8.5),
(28,10,8.5);

INSERT INTO ocjene (id_film,id_korisnik,ocjena) VALUES
(29,1,8.5),
(29,2,8.5),
(29,3,8.5),
(29,4,8.5),
(29,5,8.5),
(29,6,8.5),
(29,7,8.5),
(29,8,8.5),
(29,9,8.5),
(29,10,8.5);

INSERT INTO ocjene (id_film,id_korisnik,ocjena) VALUES
(30,1,8.5),
(30,2,8.5),
(30,3,8.5),
(30,4,8.5),
(30,5,8.5),
(30,6,8.5),
(30,7,8.5),
(30,8,8.5),
(30,9,8.5),
(30,10,8.5);


SELECT
    f.naslov,
    ROUND(AVG(o.ocjena),1) prosjek
FROM filmovi f
JOIN ocjene o ON f.id_film=o.id_film
GROUP BY f.id_film;

SELECT
    f.id_film,
    f.naslov,
    GROUP_CONCAT(DISTINCT z.naziv ORDER BY z.naziv SEPARATOR ', ') AS zanr,
    f.godina,
    f.trajanje,
    ROUND(AVG(o.ocjena),1) AS ocjena,
    r.ime_prezime AS reziser,
    zem.naziv AS zemlja
FROM filmovi f
INNER JOIN reziseri r
    ON f.id_reziser = r.id_reziser
INNER JOIN zemlje zem
    ON f.id_zemlja = zem.id_zemlja
LEFT JOIN film_zanr fz
    ON f.id_film = fz.id_film
LEFT JOIN zanrovi z
    ON fz.id_zanr = z.id_zanr
LEFT JOIN ocjene o
    ON f.id_film = o.id_film
GROUP BY
    f.id_film,
    f.naslov,
    f.godina,
    f.trajanje,
    r.ime_prezime,
    zem.naziv
ORDER BY f.naslov;
