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

if (isset($_GET["id"])){
  $albumId = validateIntInput($_GET["id"]);
}
else{
  $albumId = null; 
}

if (true === is_null($albumId)) {
    handleError("ID d'artiste invalide ou mal formatté passé en paramètre.");
}
$album =[];
try {
    $album = $db->executeQuery(<<<SQL
        SELECT id, name, cover, release_date
        FROM album
        WHERE id = :id
        SQL, ['id' => $albumId]);
} catch (PDOException $e) {
    handleError("Impossible de trouver l album");
}

$songs =[];
try {
    $songs = $db->executeQuery(<<<SQL
        SELECT album_id, name, duration, note
        FROM song
        WHERE album_id = :id
        SQL, ['id' => $albumId]);
} catch (PDOException $e) {
    handleError("Impossible de lire les albums de trouver les musiques");
}

$albumHtml = renderAlbumPage($album[0], $songs);

$html =<<<HTML
    $albumHtml
HTML;

$rawCSS = globalcss();


echo new HTMLPage(" - Artistes")
    ->addRawStyle($rawCSS)
    ->setupNavigationTransition()
    ->addContent($html)
    ->addStylesheet("./style.css")
    ->render();
