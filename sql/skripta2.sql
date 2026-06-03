use videoteka_filmovi;

SELECT
    f.id_film,
    f.naslov,
    GROUP_CONCAT(
        DISTINCT z.naziv
        ORDER BY z.naziv
        SEPARATOR ', '
    ) AS zanr,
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


ALTER TABLE korisnici
ADD korisnicko_ime VARCHAR(50)
AFTER prezime;

UPDATE korisnici
SET korisnicko_ime =
REPLACE(
REPLACE(
REPLACE(
REPLACE(
REPLACE(
LOWER(CONCAT(LEFT(ime,1), prezime)),
'č','c'),
'ć','c'),
'š','s'),
'ž','z'),
'đ','d')
WHERE korisnicko_ime IS NULL;

RENAME TABLE videoteka TO zeljeni_filmovi;
SHOW CREATE TABLE zeljeni_filmovi;