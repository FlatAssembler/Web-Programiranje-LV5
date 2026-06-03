<?php

function connectToDB(){

    $conn = mysqli_connect(
        "localhost",
        "film1",
        "password1",
        "videoteka_filmovi"
    );

    if (!$conn)
    {
        die("Greška kod spajanja na bazu.");
    }

    mysqli_set_charset($conn, "utf8mb4");

    return $conn;

}