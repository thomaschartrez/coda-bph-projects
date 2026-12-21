<?php

const DEFAULT_PASSWORD_SIZE = 10;

/**
 * Summary of generatedSelectOptions
 * @param int $select index du choix par default de la liste deroulante 
 * @return string retourne les options avec la valeur par default selectionné
 */
function generatedSelectOptions(int $select): string{
    $strselect = "";
    for ($i = 8; $i < 43; $i++){
        if ($i == $select){
          $strselect .= "<option value=\"$i\" selected>$i</option>";
        }
        else
          $strselect .= "<option value=\"$i\">$i</option>";

    }
    return $strselect;
}

/**
 * cette foncton retourne un charactere aleatoire d une chaine
 * @param string liste les charactere a tiré
 * @return string charactere tiré
 */
function return_char(string $str): string{
    $index = random_int(0, strlen($str) -1);
    return $str[$index];
}

/**
 * Summary of create_mdp   cree un mot de passe
 * @param int $upper option d obligation de majuscule
 * @param int $lower option d obligation de minuscule
 * @param int $spec option d obligation de caractere special
 * @param int $chiffre aption d obligation de chiffre
 * @param int $lenght longueur du mot de pass demander
 * @return string retourne le mot de pass ou une chaine vide si il n y a aucune option
 */
function create_mdp(int $upper,int $lower, int $spec, int $chiffre, int $lenght ){
    if ($upper === 0 && $lower === 0  && $spec === 0  && $chiffre === 0 ){
        return "";
    }
    $mdp ="";
    $i = 0;
    if ($upper === 1){
        $mdp .= return_char("ABCDEFGHIJKLMNOPQRSTUVWXYZ");
        $i++;
    }
    if ($lower === 1){
        $mdp .= return_char("abcdefghijklmnopqrstuvwxyz");
        $i++;
    }
    if ($chiffre === 1){
        $mdp .= return_char("0123456789");
        $i++;
    }
    if ($spec === 1){
        $mdp .= return_char("!\"#$%&'()*+,-./:;<=>?@[\]^_`{|}~");
        $i++;
    }
    for ($j = $i; $j < $lenght; $j++){
        $mdp .= return_char("0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz!\"#$%&'()*+,-./:;<=>?@[\]^_`{|}~");
    }
    for ($i = strlen($mdp) - 1; $i > 0; $i--) {
        $j = random_int(0, $i);
        [$mdp[$i], $mdp[$j]] = [$mdp[$j], $mdp[$i]];
    }
    return $mdp;
}


$formUpperCase = 1;
$formMinCase = 1;
$formSpecCase = 1;
$formChiffreCase = 1;
$lenght = DEFAULT_PASSWORD_SIZE;
if($_SERVER["REQUEST_METHOD"] === "POST"){
    $formUpperCase = (int)htmlspecialchars($_POST["maj"] ?? 0);
    $formMinCase = (int)htmlspecialchars($_POST["min"] ?? 0);
    $formSpecCase = (int)htmlspecialchars($_POST["spec"] ?? 0);
    $formChiffreCase = (int)htmlspecialchars($_POST["chiffre"] ?? 0);
    $lenght = (int)htmlspecialchars($_POST["longueur"] ?? DEFAULT_PASSWORD_SIZE);
}

if($lenght < 8 || $lenght > 42)
    $lenght = DEFAULT_PASSWORD_SIZE;
$generatedopt = generatedSelectOptions($lenght);


$isUpperCaseChecked = $formUpperCase === 1 ? 'checked' : '';
$isMinCaseChecked = $formMinCase === 1 ? 'checked' : '';
$isSpecChecked = $formSpecCase === 1 ? 'checked' : '';
$isChiffreChecked = $formChiffreCase === 1 ? 'checked' : '';
$motdepasse = create_mdp($formUpperCase, $formMinCase, $formSpecCase, $formChiffreCase, $lenght);
$alert = "";
if ($motdepasse === ""){
    $alert = "<p class=alert>WRONG INPUT please select at least one option</p>";
}

$motdepasseHtml = htmlspecialchars($motdepasse, ENT_QUOTES, 'UTF-8');
$mdphtml = <<<html
                <p class="mdp">$motdepasseHtml</p>
html;
$html = <<<HTML
        <!doctype html>
        <html lang="fr">
        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <title>Générateur de mot de passe</title>
            <style>
                * {
                    box-sizing: border-box;
                }
                body {
                    margin: 0;
                    min-height: 100vh;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    padding: 1rem;
                    background-color: black;
                    color: rgb(3, 251, 3);
                }
                .box {
                    width: 100%;
                    max-width: 80rem;
                    border: 3px solid rgb(3, 251, 3);
                    border-radius: 10px;
                    overflow: hidden;
                }
                .section-mdp {
                    padding: 2rem 1.5rem;
                    border-bottom: 3px solid rgb(3, 251, 3);
                    text-align: center;
                }
                .alert{
                    text-align: center;
                    color: red;
                }
                h1 {
                    margin: 0 0 1.5rem;
                    font-size: 1.3rem;
                }
                .mdp {
                    margin: 0;
                    padding: 1rem;
                    border: 2px solid white;
                    border-radius: 6px;
                    color: white;
                    font-size: 1.5rem;
                    overflow-wrap: anywhere;
                }
                form {
                    display: grid;
                    grid-template-columns: repeat(2, 1fr);
                    gap: 1rem;
                    padding: 1.5rem;
                }
                label {
                    display: flex;
                    align-items: center;
                    gap: 0.5rem;
                    cursor: pointer;
                }
                .longueur {
                    grid-column: 1 / -1;
                    justify-content: center;
                }
                select,
                button {
                    font: inherit;
                    color: rgb(3, 251, 3);
                    background-color: black;
                    border: 2px solid rgb(3, 251, 3);
                    border-radius: 6px;
                    padding: 0.4rem 0.8rem;
                    cursor: pointer;
                }
                input[type="checkbox"] {
                    width: 1.1rem;
                    height: 1.1rem;
                    accent-color: rgb(3, 251, 3);
                }
                button {
                    grid-column: 1 / -1;
                    padding: 0.8rem;
                    text-transform: uppercase;
                    font-weight: bold;
                }
                button:hover {
                    background-color: rgb(3, 251, 3);
                    color: black;
                }
            </style>
        </head>
        <body>
        <main class="box">
            <section class="section-mdp">
                <h1>Mot de passe</h1>
                $motdepasseHtml
            </section>

            <form method="post" action"/"">
                <label class="longueur">
                    Longueur
                    <select name="longueur">
                        $generatedopt
                    </select>
                </label>
                <label><input type="checkbox" name="maj" value="1" {$isUpperCaseChecked}>Majuscules</label>
                <label><input type="checkbox" name="spec" value="1" {$isSpecChecked}>Caractères spéciaux</label>
                <label><input type="checkbox" name="min" value="1"{$isMinCaseChecked}>Minuscules</label>
                <label><input type="checkbox" name="chiffre" value="1" {$isChiffreChecked}>Chiffres</label>
                <button type="submit">Générer</button>
            </form>
            $alert
        </main>
        </body>
        </html>
        HTML;
echo $html;