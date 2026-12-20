<?php
require_once("inc/page.inc.php");
require_once("inc/components.inc.php");
require_once("inc/utils.inc.php");
require_once("inc/database.inc.php");


$db = null;
try{
    $db = new DatabaseManager("mysql:host=mysql;dbname=lowify;charset=utf8mb4", "lowify", "lowifypassword");
}
catch(PDOException $e){
    handleError($e->getMessage()); // handleError("impossible de se connecter a la base de donnée)
}


$artirts = [];
try {
    $artirts = $db->executeQuery(<<<SQL
        SELECT *
        FROM artist
        SQL);
}
catch(PDOException $e){
    handleError($e->getMessage()); // handleError("impossible de se connecter a la base de donnée)
}

$artirtsList = "";
foreach($artirts as $artist){
    $artirtsList .= renderArtistCard($artist);
}

$html = <<<HTML
    <h1>
        Artists
    </h1> 
    <ul>
        $artirtsList
    </ul>
HTML;

$rawCSS = globalcss();

echo new HTMLPage("lowify - artists")
->addRawStyle($rawCSS)
->addStylesheet("./style.css")
->setupNavigationTransition()
->addContent($html)
->render();
