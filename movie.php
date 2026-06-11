<?php

include 'includes/header.php';
include 'config/config.php';

if(!isset($_GET['imdbID'])){
    die("Film nije pronađen.");
}

$imdbID = $_GET['imdbID'];

$url =
"https://www.omdbapi.com/?apikey="
.$apiKey.
"&i="
.$imdbID;

$json = file_get_contents($url);

$movie = json_decode(
    $json,
    true
);

?>

<div class="row">

<div class="col-md-4">

<?php

$poster = $movie['Poster'];

if(
    empty($poster)
    ||
    $poster == "N/A"
){
    $poster = "assets/images/no-poster.jpg";
}
?>

<img
src="<?= $poster ?>"
class="card-img-top"
style="height:400px;object-fit:cover;"
onerror="this.src='assets/images/no-poster.jpg'">

</div>

<div class="col-md-8">

<h1>
<?= $movie['Title'] ?>
</h1>

<p>
<strong>Godina:</strong>
<?= $movie['Year'] ?>
</p>

<p>
<strong>Žanr:</strong>
<?= $movie['Genre'] ?>
</p>

<p>
<strong>Redatelj:</strong>
<?= $movie['Director'] ?>
</p>

<p>
<strong>Glumci:</strong>
<?= $movie['Actors'] ?>
</p>

<p>
<strong>Trajanje:</strong>
<?= $movie['Runtime'] ?>
</p>

<p>
<strong>IMDb ocjena:</strong>
<?= $movie['imdbRating'] ?>/10
</p>

<p>
<strong>Opis:</strong>
</p>

<p>
<?= $movie['Plot'] ?>
</p>

<a
href="https://www.imdb.com/title/<?= $movie['imdbID'] ?>"
target="_blank"
class="btn btn-warning">
Pogledaj na IMDb
</a>

</div>

</div>

<?php include 'includes/footer.php'; ?>