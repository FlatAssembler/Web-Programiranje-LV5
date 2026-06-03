<?php
require_once __DIR__ . '/db.php';

mysqli_report(
    MYSQLI_REPORT_ERROR |
    MYSQLI_REPORT_STRICT
);

function dohvatiFilmove(){
$conn = connectToDB();
$sql = "SELECT
    f.id_film,
    f.naslov,
    GROUP_CONCAT(
        DISTINCT z.naziv
        ORDER BY z.naziv
        SEPARATOR ', '
    ) AS zanr,
    f.godina,
    f.trajanje,
    COALESCE(
    ROUND(AVG(o.ocjena),1),
    0.0
) AS ocjena,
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

ORDER BY f.naslov";
$result = mysqli_query($conn,$sql);
return $result;
}

function dohvatiZanrove()
{
    $conn = connectToDB();

    $sql = "
        SELECT
            id_zanr,
            naziv
        FROM zanrovi
        ORDER BY naziv
    ";

    return mysqli_query($conn, $sql);
}

function dohvatiFilmoveFiltrirano(
    $godinaOd = null,
    $godinaDo = null,
    $ocjena = null,
    $zanr = null
)
{
    $conn = connectToDB();

    $sql = "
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
            COALESCE(
    ROUND(AVG(o.ocjena),1),
    0.0
) AS ocjena,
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
    ";

    $where = [];
    $params = [];
    $types = "";

    if (!empty($godinaOd))
    {
        $where[] = "f.godina >= ?";
        $params[] = (int)$godinaOd;
        $types .= "i";
    }

    if (!empty($godinaDo))
    {
        $where[] = "f.godina <= ?";
        $params[] = (int)$godinaDo;
        $types .= "i";
    }

if (!empty($zanr))
{
    $where[] = "
    EXISTS
    (
        SELECT 1
        FROM film_zanr fz2
        WHERE fz2.id_film = f.id_film
        AND fz2.id_zanr = ?
    )
    ";

    $params[] = (int)$zanr;
    $types .= "i";
}

    if (count($where) > 0)
    {
        $sql .= " WHERE " . implode(" AND ", $where);
    }

    $sql .= "
    GROUP BY
        f.id_film,
        f.naslov,
        f.godina,
        f.trajanje,
        r.ime_prezime,
        zem.naziv
    ";

    if (!empty($ocjena))
    {
        $sql .= " HAVING ROUND(AVG(o.ocjena),1) >= ? ";

        $params[] = (float)$ocjena;
        $types .= "d";
    }

    $sql .= "
    ORDER BY f.naslov
    ";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt)
    {
        die(mysqli_error($conn));
    }

    if (!empty($params))
    {
        mysqli_stmt_bind_param(
            $stmt,
            $types,
            ...$params
        );
    }

    mysqli_stmt_execute($stmt);

    return mysqli_stmt_get_result($stmt);
}

function dohvatiFilm($idFilm)
{
    $conn = connectToDB();

    $sql = "
    SELECT
        f.id_film,
        f.naslov,
        f.opis,
        f.godina,
        f.trajanje,
        f.slika,
        ROUND(AVG(o.ocjena),1) AS ocjena,
        r.ime_prezime AS reziser,
        zem.naziv AS zemlja,
        GROUP_CONCAT(
            DISTINCT z.naziv
            ORDER BY z.naziv
            SEPARATOR ', '
        ) AS zanr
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

    WHERE f.id_film = ?

    GROUP BY f.id_film
    ";

    $stmt = mysqli_prepare($conn,$sql);

    mysqli_stmt_bind_param(
        $stmt,
        "i",
        $idFilm
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    return mysqli_fetch_assoc($result);
}

function dohvatiRezisere()
{
    $conn = connectToDB();

    $sql = "
        SELECT
            id_reziser,
            ime_prezime
        FROM reziseri
        ORDER BY ime_prezime
    ";

    return mysqli_query($conn, $sql);
}

function dohvatiZemlje()
{
    $conn = connectToDB();

    $sql = "
        SELECT
            id_zemlja,
            naziv
        FROM zemlje
        ORDER BY naziv
    ";

    return mysqli_query($conn, $sql);
}

function uploadSlikeFilma($file)
{
    if(!isset($file) || $file['error'] == UPLOAD_ERR_NO_FILE)
    {
        return '';
    }

    if($file['error'] != UPLOAD_ERR_OK)
    {
        return false;
    }

    $dozvoljeniTipovi = ['image/jpeg', 'image/png', 'image/webp'];

    if(!in_array($file['type'], $dozvoljeniTipovi))
    {
        return false;
    }

    $ekstenzija = pathinfo($file['name'], PATHINFO_EXTENSION);
    $noviNaziv = uniqid('film_', true) . '.' . strtolower($ekstenzija);

    $putanja = __DIR__ . '/../uploads/filmovi/' . $noviNaziv;

    if(!move_uploaded_file($file['tmp_name'], $putanja))
    {
        return false;
    }

    return $noviNaziv;
}

function dodajFilm(
    $naslov,
    $godina,
    $trajanje,
    $opis,
    $slika,
    $idReziser,
    $idZemlja,
    $zanrovi
)
{
    $conn = connectToDB();

    mysqli_begin_transaction($conn);

    try
    {
        $sql = "
        INSERT INTO filmovi
        (
            naslov,
            godina,
            trajanje,
            opis,
            slika,
            id_reziser,
            id_zemlja
        )
        VALUES
        (
            ?, ?, ?, ?, ?, ?, ?
        )";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "siissii",
            $naslov,
            $godina,
            $trajanje,
            $opis,
             $slika,
            $idReziser,
            $idZemlja
        );

        mysqli_stmt_execute($stmt);

        $idFilm = mysqli_insert_id($conn);

        $sql = "
        INSERT INTO film_zanr
        (
            id_film,
            id_zanr
        )
        VALUES
        (
            ?, ?
        )";

        $stmt = mysqli_prepare($conn, $sql);

        foreach($zanrovi as $idZanr)
        {
            mysqli_stmt_bind_param(
                $stmt,
                "ii",
                $idFilm,
                $idZanr
            );

            mysqli_stmt_execute($stmt);
        }

        mysqli_commit($conn);

        return true;
    }
    catch(Exception $e)
    {
        mysqli_rollback($conn);

        return false;
    }
}

function dodajFilmTran(
    $naslov,
    $godina,
    $trajanje,
    $opis,
$slika,
    $reziser,
    $noviReziser,

    $zemlja,
    $novaZemlja,

    $zanrovi
)
{
    $conn = connectToDB();

    mysqli_begin_transaction($conn);

    try
    {
        /*
         * REŽISER
         */

        if($reziser == 'novo')
        {
            $sql = "
            INSERT INTO reziseri
            (
                ime_prezime
            )
            VALUES
            (
                ?
            )";

            $stmt = mysqli_prepare($conn, $sql);

            mysqli_stmt_bind_param(
                $stmt,
                "s",
                $noviReziser
            );

            mysqli_stmt_execute($stmt);

            $idReziser = mysqli_insert_id($conn);
        }
        else
        {
            $idReziser = (int)$reziser;
        }

        /*
         * ZEMLJA
         */

        if($zemlja == 'novo')
        {
            $sql = "
            INSERT INTO zemlje
            (
                naziv
            )
            VALUES
            (
                ?
            )";

            $stmt = mysqli_prepare($conn, $sql);

            mysqli_stmt_bind_param(
                $stmt,
                "s",
                $novaZemlja
            );

            mysqli_stmt_execute($stmt);

            $idZemlja = mysqli_insert_id($conn);
        }
        else
        {
            $idZemlja = (int)$zemlja;
        }

        /*
         * FILM
         */

        $sql = "
        INSERT INTO filmovi
        (
            naslov,
            godina,
            trajanje,
            opis,
            slika,
            id_reziser,
            id_zemlja
        )
        VALUES
        (
            ?, ?, ?, ?, ?, ?, ?
        )";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "siissii",
            $naslov,
            $godina,
            $trajanje,
            $opis,
            $slika,
            $idReziser,
            $idZemlja
        );

        mysqli_stmt_execute($stmt);

        $idFilm = mysqli_insert_id($conn);

        /*
         * FILM_ZANR
         */

        $sql = "
        INSERT INTO film_zanr
        (
            id_film,
            id_zanr
        )
        VALUES
        (
            ?, ?
        )";

        $stmt = mysqli_prepare($conn, $sql);

        foreach($zanrovi as $idZanr)
        {
            mysqli_stmt_bind_param(
                $stmt,
                "ii",
                $idFilm,
                $idZanr
            );

            mysqli_stmt_execute($stmt);
        }

        mysqli_commit($conn);

        return true;
    }
    catch(Exception $e)
    {
        mysqli_rollback($conn);

        return false;
    }
}

function dohvatiFilmPoId($idFilm)
{
    $conn = connectToDB();

    $sql = "
    SELECT
        *
    FROM filmovi
    WHERE id_film = ?
    ";

    $stmt = mysqli_prepare($conn,$sql);

    mysqli_stmt_bind_param(
        $stmt,
        "i",
        $idFilm
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    return mysqli_fetch_assoc($result);
}

function dohvatiZanroveFilma($idFilm)
{
    $conn = connectToDB();

    $sql = "
    SELECT
        id_zanr
    FROM film_zanr
    WHERE id_film = ?
    ";

    $stmt = mysqli_prepare($conn,$sql);

    mysqli_stmt_bind_param(
        $stmt,
        "i",
        $idFilm
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $zanrovi = [];

    while($row = mysqli_fetch_assoc($result))
    {
        $zanrovi[] = $row['id_zanr'];
    }

    return $zanrovi;
}

function azurirajFilmTran(
    $idFilm,

    $naslov,
    $godina,
    $trajanje,
    $opis,

    $reziser,
    $noviReziser,

    $zemlja,
    $novaZemlja,

    $zanrovi
)
{
    $conn = connectToDB();

    mysqli_begin_transaction($conn);

    try
    {
        /*
         * REŽISER
         */

        if($reziser == 'novo')
        {
            $sql = "
            INSERT INTO reziseri
            (
                ime_prezime
            )
            VALUES
            (
                ?
            )";

            $stmt = mysqli_prepare($conn,$sql);

            mysqli_stmt_bind_param(
                $stmt,
                "s",
                $noviReziser
            );

            mysqli_stmt_execute($stmt);

            $idReziser = mysqli_insert_id($conn);
        }
        else
        {
            $idReziser = (int)$reziser;
        }

        /*
         * ZEMLJA
         */

        if($zemlja == 'novo')
        {
            $sql = "
            INSERT INTO zemlje
            (
                naziv
            )
            VALUES
            (
                ?
            )";

            $stmt = mysqli_prepare($conn,$sql);

            mysqli_stmt_bind_param(
                $stmt,
                "s",
                $novaZemlja
            );

            mysqli_stmt_execute($stmt);

            $idZemlja = mysqli_insert_id($conn);
        }
        else
        {
            $idZemlja = (int)$zemlja;
        }

        /*
         * UPDATE FILM
         */

        $sql = "
        UPDATE filmovi
        SET
            naslov = ?,
            godina = ?,
            trajanje = ?,
            opis = ?,
            id_reziser = ?,
            id_zemlja = ?
        WHERE id_film = ?
        ";

        $stmt = mysqli_prepare($conn,$sql);

        mysqli_stmt_bind_param(
            $stmt,
            "siisiii",
            $naslov,
            $godina,
            $trajanje,
            $opis,
            $idReziser,
            $idZemlja,
            $idFilm
        );

        mysqli_stmt_execute($stmt);

        /*
         * OBRIŠI STARE ŽANROVE
         */

        $sql = "
        DELETE FROM film_zanr
        WHERE id_film = ?
        ";

        $stmt = mysqli_prepare($conn,$sql);

        mysqli_stmt_bind_param(
            $stmt,
            "i",
            $idFilm
        );

        mysqli_stmt_execute($stmt);

        /*
         * DODAJ NOVE ŽANROVE
         */

        $sql = "
        INSERT INTO film_zanr
        (
            id_film,
            id_zanr
        )
        VALUES
        (
            ?, ?
        )";

        $stmt = mysqli_prepare($conn,$sql);

        foreach($zanrovi as $idZanr)
        {
            mysqli_stmt_bind_param(
                $stmt,
                "ii",
                $idFilm,
                $idZanr
            );

            mysqli_stmt_execute($stmt);
        }

        mysqli_commit($conn);

        return true;
    }
    catch(Exception $e)
    {
        mysqli_rollback($conn);

        return false;
    }
}

function obrisiFilm($idFilm)
{
    $conn = connectToDB();

    mysqli_begin_transaction($conn);

    try
    {
        /*
         * film_zanr
         */

        $sql = "
        DELETE FROM film_zanr
        WHERE id_film = ?
        ";

        $stmt = mysqli_prepare($conn,$sql);

        mysqli_stmt_bind_param(
            $stmt,
            "i",
            $idFilm
        );

        mysqli_stmt_execute($stmt);

        /*
         * ocjene
         */

        $sql = "
        DELETE FROM ocjene
        WHERE id_film = ?
        ";

        $stmt = mysqli_prepare($conn,$sql);

        mysqli_stmt_bind_param(
            $stmt,
            "i",
            $idFilm
        );

        mysqli_stmt_execute($stmt);

        /*
         * film
         */

        $sql = "
        DELETE FROM filmovi
        WHERE id_film = ?
        ";

        $stmt = mysqli_prepare($conn,$sql);

        mysqli_stmt_bind_param(
            $stmt,
            "i",
            $idFilm
        );

        mysqli_stmt_execute($stmt);

        mysqli_commit($conn);

        return true;
    }
    catch(Exception $e)
    {
        mysqli_rollback($conn);

        return false;
    }
}

function validirajFilm(
    $naslov,
    $godina,
    $trajanje,

    $reziser,
    $noviReziser,

    $zemlja,
    $novaZemlja,

    $zanrovi
)
{
    $greske = [];

    if(trim($naslov) == '')
    {
        $greske[] =
            "Naslov filma je obavezan.";
    }

    if(
        !is_numeric($godina)
        ||
        $godina < 1900
        ||
        $godina > date('Y')
    )
    {
        $greske[] =
            "Godina nije ispravna.";
    }

    if(
        !is_numeric($trajanje)
        ||
        $trajanje <= 0
    )
    {
        $greske[] =
            "Trajanje mora biti veće od 0.";
    }

    if($reziser == ""){
        $greske[] =
            "Odaberite jednog režisera.";
    }

    if(
        $reziser == 'novo'
        &&
        trim($noviReziser) == ''
    )
    {
        $greske[] =
            "Upišite novog režisera.";
    }


    if($zemlja == ""){
        $greske[] =
            "Odaberite jednu zemlju.";
    }

    if(
        $zemlja == 'novo'
        &&
        trim($novaZemlja) == ''
    )
    {
        $greske[] =
            "Upišite novu zemlju.";
    }

    if(empty($zanrovi))
    {
        $greske[] =
            "Odaberite barem jedan žanr.";
    }

    return $greske;
}

function postojiEmail($email)
{
    $conn = connectToDB();

    $sql = "
    SELECT id_korisnik
    FROM korisnici
    WHERE email = ?
    ";

    $stmt = mysqli_prepare($conn,$sql);

    mysqli_stmt_bind_param(
        $stmt,
        "s",
        $email
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    return mysqli_num_rows($result) > 0;
}

function postojiKorisnickoIme($korisnickoIme)
{
    $conn = connectToDB();

    $sql = "
    SELECT id_korisnik
    FROM korisnici
    WHERE korisnicko_ime = ?
    ";

    $stmt = mysqli_prepare($conn,$sql);

    mysqli_stmt_bind_param(
        $stmt,
        "s",
        $korisnickoIme
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    return mysqli_num_rows($result) > 0;
}

function validirajRegistraciju(
    $ime,
    $prezime,
    $korisnickoIme,
    $email,
    $lozinka,
    $potvrdaLozinke
)
{
    $greske = [];

    if(trim($ime) == '')
    {
        $greske[] = "Ime je obavezno.";
    }

    if(trim($prezime) == '')
    {
        $greske[] = "Prezime je obavezno.";
    }

    if(trim($korisnickoIme) == '')
    {
        $greske[] =
            "Korisničko ime je obavezno.";
    }

    if(postojiKorisnickoIme($korisnickoIme))
    {
        $greske[] =
            "Korisničko ime već postoji.";
    }

    if(!filter_var($email,FILTER_VALIDATE_EMAIL))
    {
        $greske[] = "Email nije ispravan.";
    }

    if(postojiEmail($email))
    {
        $greske[] = "Email već postoji.";
    }

    if(strlen($lozinka) < 6)
    {
        $greske[] =
            "Lozinka mora imati najmanje 6 znakova.";
    }

    if($lozinka != $potvrdaLozinke)
    {
        $greske[] =
            "Lozinke se ne podudaraju.";
    }

    return $greske;
}

function registrirajKorisnika(
    $ime,
    $prezime,
    $korisnickoIme,
    $email,
    $lozinka
)
{
    $conn = connectToDB();

    mysqli_begin_transaction($conn);

    try
    {
        $hash = password_hash(
            $lozinka,
            PASSWORD_DEFAULT
        );

        $sql = "
        INSERT INTO korisnici
        (
            ime,
            prezime,
            korisnicko_ime,
            email,
            lozinka_hash,
            uloga,
            status,
            datum_registracije
        )
        VALUES
        (
            ?, ?, ?, ?, ?, 'user', 0, NOW()
        )
        ";

        $stmt = mysqli_prepare($conn,$sql);

        mysqli_stmt_bind_param(
            $stmt,
            "sssss",
            $ime,
            $prezime,
            $korisnickoIme,
            $email,
            $hash
        );

        mysqli_stmt_execute($stmt);

        $idKorisnik =
            mysqli_insert_id($conn);

        $aktivacijskiKod =
            bin2hex(random_bytes(32));

        $sql = "
        INSERT INTO aktivacija
        (
            id_korisnik,
            aktivacijski_kod,
            datum_kreiranja,
            iskoristen
        )
        VALUES
        (
            ?, ?, NOW(), 0
        )
        ";

        $stmt = mysqli_prepare($conn,$sql);

        mysqli_stmt_bind_param(
            $stmt,
            "is",
            $idKorisnik,
            $aktivacijskiKod
        );

        mysqli_stmt_execute($stmt);

        mysqli_commit($conn);

        return $aktivacijskiKod;
    }
    catch(Exception $e)
    {
        mysqli_rollback($conn);

        return false;
    }
}

function aktivirajRacun($kod)
{
    $conn = connectToDB();

    mysqli_begin_transaction($conn);

    try
    {
        $sql = "
        SELECT
            id_korisnik
        FROM aktivacija
        WHERE aktivacijski_kod = ?
        AND iskoristen = 0
        ";

        $stmt = mysqli_prepare($conn,$sql);

        mysqli_stmt_bind_param(
            $stmt,
            "s",
            $kod
        );

        mysqli_stmt_execute($stmt);

        $result =
            mysqli_stmt_get_result($stmt);

        $aktivacija =
            mysqli_fetch_assoc($result);

        if(!$aktivacija)
        {
            throw new Exception();
        }

        $idKorisnik =
            $aktivacija['id_korisnik'];

                $sql = "
        UPDATE korisnici
        SET
            status = 1
        WHERE id_korisnik = ?
        ";

        $stmt = mysqli_prepare($conn,$sql);

        mysqli_stmt_bind_param(
            $stmt,
            "i",
            $idKorisnik
        );

        mysqli_stmt_execute($stmt);

                $sql = "
        UPDATE aktivacija
        SET
            datum_aktivacije = NOW(),
            iskoristen = 1
        WHERE aktivacijski_kod = ?
        ";

        $stmt = mysqli_prepare($conn,$sql);

        mysqli_stmt_bind_param(
            $stmt,
            "s",
            $kod
        );

        mysqli_stmt_execute($stmt);

                mysqli_commit($conn);

        return true;
    }
    catch(Exception $e)
    {
        mysqli_rollback($conn);

        return false;
    }
}

function prijavaKorisnika(
    $korisnickoIme,
    $lozinka
)
{
    $conn = connectToDB();

    $sql = "
    SELECT *
    FROM korisnici
    WHERE korisnicko_ime = ?
    ";

    $stmt = mysqli_prepare($conn,$sql);

    mysqli_stmt_bind_param(
        $stmt,
        "s",
        $korisnickoIme
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $korisnik =
        mysqli_fetch_assoc($result);

    if(!$korisnik)
    {
        return 'NE_POSTOJI';
    }

    if($korisnik['status'] == 0)
    {
        return 'DEAKTIVIRAN';
    }

    if(!password_verify(
    $lozinka,
    $korisnik['lozinka_hash']
    ))
    {
        return 'POGRESNA_LOZINKA';
    }

    return $korisnik;
}

function azurirajZadnjuPrijavu($idKorisnik)
{
    $conn = connectToDB();

    $sql = "
    UPDATE korisnici
    SET zadnja_prijava = NOW()
    WHERE id_korisnik = ?
    ";

    $stmt = mysqli_prepare($conn,$sql);

    mysqli_stmt_bind_param(
        $stmt,
        "i",
        $idKorisnik
    );

    mysqli_stmt_execute($stmt);
}

function dohvatiOcjenuKorisnika($idFilm, $idKorisnik)
{
    $conn = connectToDB();

    $sql = "SELECT ocjena FROM ocjene WHERE id_film = ? AND id_korisnik = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $idFilm, $idKorisnik);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    return mysqli_fetch_assoc($result);
}

function spremiOcjenuFilma($idFilm, $idKorisnik, $ocjena)
{
    $conn = connectToDB();

    $sql = "
        INSERT INTO ocjene
        (
            id_film,
            id_korisnik,
            ocjena,
            datum_ocjene
        )
        VALUES
        (
            ?, ?, ?, NOW()
        )
        ON DUPLICATE KEY UPDATE
            ocjena = VALUES(ocjena),
            datum_ocjene = NOW()
    ";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "iid", $idFilm, $idKorisnik, $ocjena);

    return mysqli_stmt_execute($stmt);
}

function dodajUZeljeneFilmove($idFilm, $idKorisnik)
{
    $conn = connectToDB();

    $sql = "
    INSERT IGNORE INTO zeljeni_filmovi
    (
        id_korisnik,
        id_film,
        datum_dodavanja
    )
    VALUES
    (
        ?, ?, NOW()
    )";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ii",
        $idKorisnik,
        $idFilm
    );

    return mysqli_stmt_execute($stmt);
}

function dohvatiMojuVideoteku($idKorisnik)
{
    $conn = connectToDB();

    $sql = "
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
    FROM zeljeni_filmovi zv

    INNER JOIN filmovi f
        ON zv.id_film = f.id_film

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

    WHERE zv.id_korisnik = ?

    GROUP BY
        f.id_film,
        f.naslov,
        f.godina,
        f.trajanje,
        r.ime_prezime,
        zem.naziv

    ORDER BY f.naslov
    ";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "i",
        $idKorisnik
    );

    mysqli_stmt_execute($stmt);

    return mysqli_stmt_get_result($stmt);
}

function dohvatiFilmoveKorisnika($idKorisnik)
{
    $conn = connectToDB();

    $sql = "
    SELECT id_film
    FROM zeljeni_filmovi
    WHERE id_korisnik = ?
    ";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "i",
        $idKorisnik
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $filmovi = [];

    while($row = mysqli_fetch_assoc($result))
    {
        $filmovi[] = $row['id_film'];
    }

    return $filmovi;
}

function obrisiIzVideoteke(
    $idFilm,
    $idKorisnik
)
{
    $conn = connectToDB();

    $sql = "
    DELETE FROM zeljeni_filmovi
    WHERE id_film = ?
    AND id_korisnik = ?
    ";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ii",
        $idFilm,
        $idKorisnik
    );

    return mysqli_stmt_execute($stmt);
}

function dohvatiKorisnike()
{
    $conn = connectToDB();

    $sql = "
    SELECT
        id_korisnik,
        korisnicko_ime,
        ime,
        prezime,
        email,
        uloga,
        status,
        datum_registracije,
        zadnja_prijava
    FROM korisnici
    ORDER BY korisnicko_ime
    ";

    return mysqli_query($conn, $sql);
}

function promijeniStatusKorisnika(
    $idKorisnik,
    $status
)
{
    $conn = connectToDB();

    $sql = "
    UPDATE korisnici
    SET status = ?
    WHERE id_korisnik = ?
    ";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ii",
        $status,
        $idKorisnik
    );

    return mysqli_stmt_execute($stmt);
}

function promijeniUloguKorisnika(
    $idKorisnik,
    $uloga
)
{
    $conn = connectToDB();

    $sql = "
    UPDATE korisnici
    SET uloga = ?
    WHERE id_korisnik = ?
    ";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "si",
        $uloga,
        $idKorisnik
    );

    return mysqli_stmt_execute($stmt);
}

function dohvatiProsjecnuOcjenuFilma($idFilm)
{
    $conn = connectToDB();

    $sql = "
    SELECT
        COALESCE(
            ROUND(AVG(ocjena),1),
            0
        ) AS prosjek
    FROM ocjene
    WHERE id_film = ?
    ";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "i",
        $idFilm
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $row = mysqli_fetch_assoc($result);

    return $row['prosjek'];
}

function dohvatiKorisnikaPoId($idKorisnik)
{
    $conn = connectToDB();

    $sql = "
    SELECT *
    FROM korisnici
    WHERE id_korisnik = ?
    ";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "i",
        $idKorisnik
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    return mysqli_fetch_assoc($result);
}

function dohvatiNaslovFilma($idFilm)
{
    $conn = connectToDB();

    $sql = "
    SELECT naslov
    FROM filmovi
    WHERE id_film = ?
    ";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "i",
        $idFilm
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $film = mysqli_fetch_assoc($result);

    return $film['naslov'];
}

function dohvatiStatistiku()
{
    $conn = connectToDB();

    $sql = "
    SELECT
        (SELECT COUNT(*) FROM filmovi) AS broj_filmova,
        (SELECT COUNT(*) FROM korisnici) AS broj_korisnika,
        (SELECT COUNT(*) FROM ocjene) AS broj_ocjena
    ";

    $result = mysqli_query($conn, $sql);

    return mysqli_fetch_assoc($result);
}