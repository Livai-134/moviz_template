<?php
require_once "libs/movie.php";
require_once "templates/header.php";

$movies = getMovies();
?>

<div class="container px-4 py-5">
    <?php if (isset($_GET["id"]) && isset($movies[$_GET["id"]])) {
        $movie = getMovieByIndex($_GET["id"]);
    ?>
        <h1><?= $movie["title"] ?></h1>
        <p>Date de sortie : <?= $movie["release_date"] ?></p>
        <p><?= $movie["summary"] ?></p>
    <?php } else { ?>
        <p>Ce film n'existe pas</p>
    <?php } ?>

    <a href="index.php" class="btn btn-primary">Retour</a>
</div>

<?php require_once "templates/footer.php" ?>
