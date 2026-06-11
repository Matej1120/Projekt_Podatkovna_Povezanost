<?php

include 'includes/header.php';
include 'config/config.php';

$movies = [];

if(isset($_GET['search']) && $_GET['search'] != ''){

    $search = urlencode($_GET['search']);

    $url =
    "https://www.omdbapi.com/?apikey="
    .$apiKey.
    "&s="
    .$search;

    $json = file_get_contents($url);

    $data = json_decode(
        $json,
        true
    );

    if(isset($data['Search'])){
        $movies = $data['Search'];
    }
}
?>

<h1>Pretraga filmova</h1>

<form method="GET" class="mb-4">

<div class="input-group">

<input
type="text"
name="search"
class="form-control"
placeholder="Upiši naziv filma..."
required>

<button
class="btn btn-primary">
Pretraži
</button>

</div>

</form>
<?php

if(
isset($_GET['search'])
&&
count($movies) == 0
){
?>

<div class="alert alert-warning">

Nema pronađenih filmova.

</div>

<?php } ?>
<div class="row">

<?php foreach($movies as $movie): ?>

<div class="col-md-3">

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

<h6>
<?= $movie['Title'] ?>
</h6>

<p>
<?= $movie['Year'] ?>
</p>

<a
href="movie.php?imdbID=<?= $movie['imdbID'] ?>"
class="btn btn-primary btn-sm">
Detalji
</a>

</div>

</div>

</div>

<?php endforeach; ?>

</div>

<?php include 'includes/footer.php'; ?>