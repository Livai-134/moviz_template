<?php

function getMovies() {
    $movies = [
        [
            "title" => "Avengers",
            "summary" => "Les super-héros s'unissent pour protéger la Terre contre Loki et son armée.",
            "release_date" => "2012-04-25"
        ],
        [
            "title" => "The Dark Knight",
            "summary" => "Batman affronte le Joker qui sème le chaos dans Gotham.",
            "release_date" => "2008-08-13"
        ],
        [
            "title" => "Spider-Man",
            "summary" => "Peter Parker est piqué par une araignée et devient Spider-Man.",
            "release_date" => "2002-06-12"
        ]
    ];

    return $movies;
}

function getMovieByIndex($index) {
    $movies = getMovies();
    return $movies[$index];
}
