<?php
require_once "inc/utils.inc.php";
function renderArtistCard(array $artirtsData): string{
    $name = $artirtsData["name"];
    $cover = $artirtsData["cover"];
    $id = $artirtsData["id"];
    return <<<HTML
        <div>
                <a href="/artist.php?id=$id">
                    <img src="$cover" alt="cover">
                    <div>$name</div>
                </a>
        </div>
    HTML;
}

function renderArtistProfil(array $dataAlbum, array $dataSong, array $dataArtist): string{
    $albumPrint ="";
    $songprint ="";

    $artistName = $dataArtist["name"];
    $artistCover = $dataArtist["cover"];
    $artistListeners = $dataArtist["monthly_listeners"];
    $artistListeners = artistListenersFormat($artistListeners);
    $artistPrint =<<<HTML
        <img  width=100px heigth=100px alt="cover album" src="$artistCover" >
        <h1>$artistName</h1>
        <p>$artistListeners mounthly listeners</p>
    HTML;
    foreach ($dataSong as $song) {
        $songName = $song["name"];
        $songAlbumCover = $song["cover"];
        $songDuration =formatDuration($song["duration"]);
        $songPrintTemp  = <<<HTML
            <li class="song">
                    <img  class="song-cover" width=40px heigth=40px alt="cover album" src="$songAlbumCover"  >
                    <span class="song-name">$songName</span>
                    <span class="song-duration">$songDuration</span>
            </li>
        HTML;
        $songprint .=  $songPrintTemp ;
    }
    foreach ($dataAlbum as $album) {
        $cover =$album["cover"];
        $nameAlbum = $album["name"];
        $releaseAlbum = substr($album["release_date"], 0, 10);
        $albumPrintTemp  = <<<HTML
        <div class="album">
            <img  width=40px heigth=40px class="album-cover" alt="cover" src="$cover">
            <p class="album-name">$nameAlbum</p>
            <p class="album-name">$releaseAlbum</p>
        </div>
        HTML;
        $albumPrint .= $albumPrintTemp;
    }
    return  $artistPrint . $songprint  ."\n" . "<ul class=\"songs\">" .$albumPrint . "</ul>";
}