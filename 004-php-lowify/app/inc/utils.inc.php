<?php
function handleError(string $message): void{
  $error = "/error.php?message=" .urlencode($message);
  header( "Location:" . $error);
    exit;
}

function validateIntInput(mixed $input):null|int{
    $sanitized = htmlspecialchars($input ?? "");

    $validatedInt = filter_var($sanitized, FILTER_VALIDATE_INT);
    
    return $validatedInt !== false ? (int) $validatedInt : null;

}


function validateStringInput(mixed $input):null|string{
    $sanitized = htmlspecialchars($input ?? "");

    return $sanitized !== false ? (string) $sanitized : null;

}


function formatDuration(int $seconds): string{
    $min = intdiv($seconds, 60);
    $rest = $seconds %60;
    return sprintf('%02d : %02d', $min, $rest);
}

function artistListenersFormat(int $artistListeners): string{
    if ($artistListeners > 1000000){
        $listeners = (int)($artistListeners / 1000000);
        $decimal =   (int)($artistListeners / 100000) - ((int)(($artistListeners / 1000000)) *10);
        return "$listeners.$decimal M" ;
    }
    if ($artistListeners > 1000){
        $listeners = $artistListeners / 1000;
        $decimal =   (int)($artistListeners / 100) - ((int)(($artistListeners / 1000)) *10);
        return "$listeners.$decimal. K" ;
    }
    return $artistListeners;
}














function globalcss(): string{
    $rawCSS = <<<CSS
    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        padding: 32px;
        background: #121212;
        color: #ffffff;
        font-family: "Helvetica Neue", Arial, sans-serif;
    }

    h1 {
        margin: 0 0 24px;
        font-size: 32px;
        font-weight: 700;
        letter-spacing: -0.5px;
    }

    ul {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 16px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    ul > div > a {
        display: flex;
        flex-direction: column;
        gap: 14px;
        padding: 16px;
        background: #181818;
        border-radius: 8px;
        cursor: pointer;
        transition: background 0.2s ease;
    }

    ul > div:hover {
        background: #282828;
    }

    img {
        width: 20rm;
        height: 20rm;
        object-fit: cover;
        border-radius: 50%;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.5);
    }

    ul > div > div  {
        font-size: 15px;
        font-weight: 600;
        color: #ffffff;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .section-title {
        margin: 32px 0 16px;
        font-size: 22px;
        font-weight: 700;
    }

    /* Albums */
    .albums {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
        gap: 16px;
    }

    .album {
        display: flex;
        flex-direction: column;
        gap: 12px;
        padding: 16px;
        background: #181818;
        border-radius: 8px;
        cursor: pointer;
        transition: background 0.2s ease;
    }

    .album:hover {
        background: #282828;
    }

    .album-cover {
        width: 10%;
        height: auto;
        aspect-ratio: 1 / 1;
        object-fit: cover;
        border-radius: 4px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.5);
    }

    .album-name {
        font-size: 15px;
        font-weight: 600;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* Titres */
    .songs {
        display: block;
        margin: 0;
        padding: 0;
        list-style: none;
        counter-reset: track;
    }

    .song {
        counter-increment: track;
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 8px 16px;
        border-radius: 4px;
        cursor: pointer;
    }

    .song:hover {
        background: #2a2a2a;
    }

    .song::before {
        content: counter(track);
        width: 20px;
        text-align: right;
        color: #b3b3b3;
        font-size: 14px;
    }

    .song-cover {
        width: 40px;
        height: 40px;
        border-radius: 4px;
        box-shadow: none;
    }

    .song-name {
        flex: 1;
        font-size: 15px;
    }

    .song-duration {
        color: #b3b3b3;
        font-size: 14px;
        font-variant-numeric: tabular-nums;
    }
    CSS;
    return $rawCSS;
}
