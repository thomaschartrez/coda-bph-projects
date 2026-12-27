<?php

require_once "inc/page.inc.php";
require_once "inc/database.inc.php";
require_once "inc/utils.inc.php";
require_once "inc/components.inc.php";

$db = null;
try {
    $db = new DatabaseManager(
        "mysql:host=mysql;dbname=lowify;charset=utf8mb4",
        "lowify",
        "lowifypassword"
    );
} catch (PDOException $e) {
    handleError("Impossible de se connecter à la base de données.");
}

$artists = [];
try {
    $artists = $db->executeQuery(<<<SQL
        SELECT name , id
        FROM artist
        ORDER BY  monthly_listeners DESC
        LIMIT 5
        SQL);
} catch (PDOException $e) {
    handleError("Impossible de lire les titres de l'artiste");
}


$newestAlbum = [];
try {
    $newestAlbum = $db->executeQuery(<<<SQL
        SELECT name, id 
        FROM album
        ORDER BY release_date DESC
        LIMIT 5
        SQL);
} catch (PDOException $e) {
    handleError("Impossible de lire les titres de l'artisteiii");
}

$bestAlbum = [];
try {
    $bestAlbum = $db->executeQuery(<<<SQL
        SELECT album.name, album.id , AVG(song.note) AS moy
        FROM album 
        INNER JOIN song 
        ON song.album_id = album.id
        GROUP BY album.id
        ORDER BY moy DESC
        LIMIT 5;
        SQL);
} catch (PDOException $e) {
    handleError("Impossible de lire les meilleurs album");
}

$htmlIndex = renderIndex($artists, $newestAlbum, $bestAlbum);

$html =<<<HTML
  $htmlIndex
HTML;

$rawCSS = globalcss();


echo new HTMLPage(" - Artistes")
    ->addRawStyle($rawCSS)
    ->setupNavigationTransition()
    ->addContent($html)
    ->addStylesheet("./style.css")
    ->render();
