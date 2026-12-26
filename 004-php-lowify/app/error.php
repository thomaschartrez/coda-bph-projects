<?php
require_once "inc/utils.inc.php";
require_once "inc/page.inc.php";



if (isset($_GET["message"])){
    $error = validateStringInput($_GET["message"]);

    if (true === is_null($error) || $error === "") {
        $error .= "message vide aucune erreur enregistré";
    }
}
else {
  $error = "message vide aucune erreur enregistré";
}

// header('Location: /artists.php/');
// exit;


$html =<<<HTML
    erreur :$error
HTML;

$rawCSS = globalcss();


echo new HTMLPage("Lowify - Artistes")
    ->addRawStyle($rawCSS)
    ->setupNavigationTransition()
    ->addContent($html)
    ->addStylesheet("./style.css")
    ->render();
