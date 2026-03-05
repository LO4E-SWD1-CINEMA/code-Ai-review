<?php
require_once __DIR__ . '/header.php';           
require_once __DIR__ . '/autoload.php';         
require_once __DIR__ . '/classes/Admin.php';  

require_once __DIR__ . '/filmbeheer.php';     


$admin = new Admin();
$fm = new FilmManager();

$gebruiker = new Gebruiker();
$zaal = new Zaal();
$locatie = new Locatie();
$medewerker = new Medewerker();

if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: login.php");
    exit;
}


if(isset($_POST['add']))  
    $melding = $admin->createUser($_POST['naam'], $_POST['email'], $_POST['wachtwoord'], $_POST['rol']);

if(isset($_POST['delete'])) 
    $admin->deleteUser($_POST['id']);

if(isset($_POST['update'])) 
    $melding = $admin->updateUser($_POST['id'], $_POST['naam'], $_POST['email'], $_POST['rol'])
        ? "Gebruiker bijgewerkt!" : "Update mislukt!";


if (isset($_POST['change_password'])) {
    $ok = $gebruiker->wijzigPassword($_POST['user_id'], $_POST['new_password']);
    $melding = $ok ? 'Wachtwoord gewijzigd.' : 'Wachtwoord wijzigen mislukt.';
}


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
