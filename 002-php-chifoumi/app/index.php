<?php
$nbperdu = (int)($_GET["phpWins"] ?? 0);
$nbgagne = (int)($_GET["playerWins"] ?? 0);
$nbegalite = (int)($_GET["draws"] ?? 0);
$nbjoue = (int)($_GET["played"] ?? 0);
 
$array = ["pierre","feuille","ciseau","lezard", "spock"];
$choix_php_pos = array_rand($array, 1);
$choix_php = $array[$choix_php_pos];
$user = trim($_GET["choix_user"] ?? "");
$user = htmlspecialchars($user, ENT_QUOTES);
if ($user === "") {
    $zone = "<p>Merci de choisir quelque chose</p>";
}
else if (!in_array($user, $array, true)) {
    $zone = "<p class=\"erreur\">Erreur : choix invalide ($user)</p>";
}
else {
    $resultat = "perdu";
    if ($user === $choix_php) {
        $resultat = "égalité";
    }
    else if (($user === "pierre" && $choix_php === "ciseau")
        ||($user === "feuille" && $choix_php === "pierre")
        ||($user === "pierre" && $choix_php === "lezard")
        ||($user === "feuille" && $choix_php === "spock")
        ||($user === "ciseau" && $choix_php === "lezard")
        ||($user === "lezard" && $choix_php === "feuille")
        ||($user === "lezard" && $choix_php === "spock")
        ||($user === "spock" && $choix_php === "pierre")
        ||($user === "spock" && $choix_php === "ciseau")
        ||($user === "ciseau" && $choix_php === "feuille")) {
        $resultat = "gagné";
    }
    $zone = "<p>PHP a choisi $choix_php</p>
            <p>vous avez choisi : $user donc vous avez : $resultat</p>";
    $nbjoue++;
    if ($resultat === "gagné") 
        $nbgagne++;
    else if( $resultat === "perdu")
        $nbperdu++;
    else
        $nbegalite++;
}
 
 
 
$statsQuery = "played=$nbjoue&amp;playerWins=$nbgagne&amp;phpWins=$nbperdu&amp;draws=$nbegalite";
 
    $html = <<< HTML
    <!doctype html>
        <html lang="en">
        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <title>Jeu Pierre, Feuille, Ciseaux, lezard, spock</title>
            <style>
                body{
                    background-color: black;
                    color: rgb(3, 251, 3);
                }
                h1 {
                    text-align: center;
                }
                form {
                    display: grid;
                    grid-template-columns: repeat(auto-fit, minmax(7rem, 1fr));
                    height: 3rem;
                    margin-left:300px;
                    margin-right:300px;
                    margin-bottom:80px;
 
                }
                form > button,select,option, a {
                    text-align: center;
                    background-color: black;
                    color: rgb(3, 251, 3);
                    border: 80px white 80px;
                }
                p {
                    text-align: center;
                    display: grid;
                    grid-template-columns: repeat(auto-fit, minmax(13rem, 1fr));
                    color: rgb(3, 251, 3);
                }
                .erreur{
                    text-align: center;
                    display: grid;
                    grid-template-columns: repeat(auto-fit, minmax(13rem, 1fr));
                    background-color: blue;
                    color: rgb(251, 3, 3);
                }
                footer {
                    margin-top: 50px;
                    text-align: center;
                }
            </style>
        </head>
        <body>
            <h1 >Jeu Pierre, Feuille, Ciseaux</h1>
            <form action="index.php" method="GET">
                <a href="index.php?choix_user=pierre&amp;$statsQuery">
                Pierre
                </a>
                <a href="index.php?choix_user=feuille&amp;$statsQuery">
                Feuille
                </a>
                <a href="index.php?choix_user=ciseau&amp;$statsQuery">
                Ciseau
                </a>
                <a href="index.php?choix_user=lezard&amp;$statsQuery">
                Lezard
                </a>
                <a href="index.php?choix_user=spock&amp;$statsQuery">
                Spock
                </a>
                <a href="index.php">
                clique pour reset
                </a>
            </form>
            $zone
            <footer>
                <h2>stats:</h2>
                <p>nb de fois gagne: $nbgagne</p>
                <p>nb fois perdu: $nbperdu</p>
                <p>nb fois egalité: $nbegalite</p>
                <p>nb fois joué: $nbjoue </p>
            </footer>
        </body>
        </html>
    HTML;
 
echo $html;