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

if (isset($_GET["search"])){
  $search = validateStringInput($_GET["search"]);
}
else{
  $search = null; 
}

if (true === is_null($search)) {
    handleError("ID d'artiste invalide ou mal formatté passé en paramètre.");
}

$searchLike = "%" . $search . "%";
$artists = [];
try {
    $artists = $db->executeQuery(<<<SQL
        SELECT *
        FROM artist
        WHERE MATCH(name) AGAINST(:search IN NATURAL LANGUAGE MODE)
        OR name LIKE :searchLike
        SQL, ['search' => $search, 'searchLike' => $searchLike]);
} catch (PDOException $e) {
    handleError("...");
}

$album = [];
try {
    $album = $db->executeQuery(<<<SQL
        SELECT album.*, artist.name AS artName
        FROM album
        LEFT JOIN artist ON artist.id = album.artist_id
        WHERE MATCH(album.name) AGAINST(:search IN NATURAL LANGUAGE MODE)
        OR album.name LIKE :searchLike
        OR MATCH(artist.name) AGAINST(:search IN NATURAL LANGUAGE MODE)
        OR artist.name LIKE :searchLike
        SQL, ['search' => $search, 'searchLike' => $searchLike]);
} catch (PDOException $e) {
    handleError("...");
}

$songs = [];
try {
    $songs = $db->executeQuery(<<<SQL
        SELECT song.*, artist.name AS artName
        FROM song
        LEFT JOIN artist ON artist.id = song.artist_id
        WHERE MATCH(song.name) AGAINST(:search IN NATURAL LANGUAGE MODE)
        OR song.name LIKE :searchLike
        OR MATCH(artist.name) AGAINST(:search IN NATURAL LANGUAGE MODE)
        OR artist.name LIKE :searchLike
        SQL, ['search' => $search, 'searchLike' => $searchLike]);
} catch (PDOException $e) {
    handleError("...");
}


$searchHtml = renderSearch($artists, $album, $songs);

$html =<<<HTML
  $searchHtml
HTML;

$rawCSS = globalcss();


echo new HTMLPage(" - Artistes")
    ->addRawStyle($rawCSS)
    ->setupNavigationTransition()
    ->addContent($html)
    ->addStylesheet("./style.css")
    ->render();
