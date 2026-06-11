<?php

include 'includes/header.php';
include 'config/config.php';

$featuredMovies = [

    'Inception',
    'Interstellar',
    'The Dark Knight',
    'Joker',
    'Titanic',
    'Avatar'

];

?>

<div class="hero mb-5">

<h1>🎬 MovieHub</h1>

<p>
Pretražujte filmove koristeći OMDb API.
</p>

<a
href="movies.php"
class="btn btn-light">
Pretraži filmove
</a>

</div>

<h2 class="mb-4">
Popularni filmovi
</h2>

<div class="row">

<?php

foreach($featuredMovies as $title){

$url =
"https://www.omdbapi.com/?apikey="
.$apiKey.
"&t="
.urlencode($title);

$json =
file_get_contents($url);

$movie =
json_decode(
$json,
true
);

?>

<div class="col-md-4">

<div class="card mb-4">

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

<div class="card-body">

<h5>
<?= $movie['Title'] ?>
</h5>

<p>
Godina: <?= $movie['Year'] ?>
</p>

<p>
IMDb: ⭐ <?= $movie['imdbRating'] ?>/10
</p>

<a
href="movie.php?imdbID=<?= $movie['imdbID'] ?>"
class="btn btn-primary">
Detalji
</a>

</div>

</div>

</div>

<?php } ?>

</div>

<?php include 'includes/footer.php'; ?>