<?php
function renderArtistCard(array $artirtsData): string{
    $name = $artirtsData["name"];
    $cover = $artirtsData["cover"];
    return <<<HTML
        <div>
                <img src="$cover" alt="cover">
                <div>$name</div>
        </div>
    HTML;
}

function renderArtistProfil(array $dataAlbum, array $dataSong, array $dataArtist): string{
    $albumPrint ="";
    $songprint ="";

    $artistName = $dataArtist["name"];
    $artistCover = $dataArtist["cover"];
    $artistListeners = $dataArtist["monthly_listeners"];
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
        $albumPrintTemp  = <<<HTML
        <div class="album">
            <img  width=40px heigth=40px class="album-cover" alt="cover" src="$cover">
            <p class="album-name">$nameAlbum</p>
        </div>
        HTML;
        $albumPrint .= $albumPrintTemp;
    }
    return  $artistPrint . $songprint  ."\n" . "<ul class=\"songs\">" .$albumPrint . "</ul>";
}