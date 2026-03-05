<?php
require_once 'header.php';
require_once 'profiel.php';
require_once 'filmbeheer.php';


$admin = new Admin();
$fm = new FilmManager();

// Alleen admins
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// USER CRUD
if(isset($_POST['add']))  
    $melding = $admin->createUser($_POST['naam'], $_POST['email'], $_POST['wachtwoord'], $_POST['rol']);

if(isset($_POST['delete'])) 
    $admin->deleteUser($_POST['id']);

if(isset($_POST['update'])) 
    $melding = $admin->updateUser($_POST['id'], $_POST['naam'], $_POST['email'], $_POST['rol'])
        ? "Gebruiker bijgewerkt!" : "Update mislukt!";

// FILM CRUD
if(isset($_POST['add_film'])) {
    $filmResult = $fm->createFilm($_POST['film_naam'], $_POST['film_locatie'], $_POST['film_datum'],
        $_POST['film_genre'], $_POST['film_zaal'], $_FILES['film_image']);
}

if(isset($_POST['delete_film'])) {
    $filmResult = $fm->deleteFilm($_POST['film_id']);
}

if(isset($_POST['update_film'])) {
    $filmResult = $fm->updateFilm(
        $_POST['film_id'],
        $_POST['film_naam'],
        $_POST['film_locatie'],
        $_POST['film_datum'],
        $_POST['film_genre'],
        $_POST['film_zaal'],
        $_FILES['film_image']
    );
}

// Ophalen data
$users = $admin->getAllUsers();
$films = $fm->getAllFilms();
require 'account.php';
?>


