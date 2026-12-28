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

function renderSearch(array $dataArtists, array $dataAlbums,array $dataSongs):string{
  $artistPrint = "";
  $albumPrint = "";
  $songPrint = "";

 foreach($dataAlbums as $album){
      $name = $album["name"];
      $id = $album["id"];
      $temp =<<<HTML
      <div>
          <a href="album.php?id=$id">
            <p>$name</p>
          </a>
      </div>
      HTML;
    $albumPrint .= $temp;
  }
  
  foreach($dataSongs as $song){
      $name = $song["name"];
      $temp =<<<HTML
      <div>
            <p>$name</p>
      </div>
      HTML;
    $songPrint .= $temp;
  } 
  
  foreach($dataArtists as $artist){
      $name = $artist["name"];
      $id = $artist["id"];
      $temp =<<<HTML
      <div>
          <a href="artist.php?id=$id">
            <p>$name</p>
          </a>
      </div>
      HTML;
    $artistPrint .= $temp;
  }
  return "artistes :" . $artistPrint . "album :" . $albumPrint . " songs :" . $songPrint;
}

    

function renderIndex(array $dataArtists, $dataNewestAlbum, $dateBestAlbum):string{
  $artistPrint = "";
  $newestAlbumPrint = "";
  $bestAlbumPrint = "";

  $search =<<<HTML
    <form action="/search.php" method="GET">
        <textarea name="search" rows="1"></textarea>
      <button type=submit>send</button>
    </form>
  HTML; 
  foreach($dataArtists as $artist){
    $name = $artist["name"];
    $id = $artist["id"];
    $temp =<<<HTML
    <div>
        <a href="artist.php?id=$id">
          <p>$name</p>
        </a>
    </div>
    HTML;
    $artistPrint .= $temp;
  }
  foreach($dataNewestAlbum as $album){
    $name = $album["name"];
    $id = $album["id"];
    $temp =<<<HTML
      <div>
        <a href="/album.php?id=$id">
        <p>newest :$name</p>
        </a>
      </div>
    HTML;
    $newestAlbumPrint .= $temp;
  }
  foreach($dateBestAlbum as $album){
    $name = $album["name"];
    $id = $album["id"];
    $temp =<<<HTML
      <div>
        <a href="/album.php?id=$id">
        <p> best : $name</p>
        </a>
      </div>
    HTML;
    $bestAlbumPrint .= $temp;
  }
  return $search . $artistPrint . $newestAlbumPrint . $bestAlbumPrint;

}

function renderAlbumPage(array $dataAlbum, array $dataSong): string{
  $songPrint = ""; 

  
  $albumName = $dataAlbum["name"];
  $albumCover = $dataAlbum["cover"];
  $albumReleaseDate = $dataAlbum["release_date"];
  $albumPrint =<<<HTML
    <img alt="cover" src="$albumCover">
    <p>$albumReleaseDate</p>
    <p>$albumName</p>
  HTML;
  foreach($dataSong as $song){
    $name = $song["name"];
    $duration = $song["duration"];
    $note = $song["note"];
    $temp =<<<HTML
      <p> 
        <span>$name</span> 
        <span>$duration</span> 
        <span>$note</span> 
      </p>
    HTML;
    $songPrint .= $temp; 
  }

  
  return $albumPrint .$songPrint;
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
        $idAlbum = $album["id"];
        $releaseAlbum = substr($album["release_date"], 0, 10);
        $albumPrintTemp  = <<<HTML
        <div class="album">
            <a href="/album.php?id=$idAlbum">
              <img  width=40px heigth=40px class="album-cover" alt="cover" src="$cover">
              <p class="album-name">$nameAlbum</p>
              <p class="album-name">$releaseAlbum</p>
            </a>
        </div>
        HTML;
        $albumPrint .= $albumPrintTemp;
    }
    return  $artistPrint . $songprint  ."\n" . "<ul class=\"songs\">" .$albumPrint . "</ul>";
}
