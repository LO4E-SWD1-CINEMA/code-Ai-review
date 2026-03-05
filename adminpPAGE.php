<?php
require_once __DIR__ . '/header.php';           
require_once __DIR__ . '/autoload.php';         
require_once __DIR__ . '/classes/Admin.php';  

require_once __DIR__ . '/filmbeheer.php';     


$admin = new Admin();
$fm = new FilmManager();

// adapters for new admin actions
$gebruiker = new Gebruiker();
$zaal = new Zaal();
$locatie = new Locatie();
$medewerker = new Medewerker();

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

// Admin: change user password
if (isset($_POST['change_password'])) {
    $ok = $gebruiker->wijzigPassword($_POST['user_id'], $_POST['new_password']);
    $melding = $ok ? 'Wachtwoord gewijzigd.' : 'Wachtwoord wijzigen mislukt.';
}

// ZAAL CRUD (simple)
if (isset($_POST['add_zaal'])) {
    $ok = $zaal->maakZaal($_POST['zaal_naam'], $_POST['zaal_plaatsen']);
    $melding = $ok ? 'Zaal toegevoegd.' : 'Zaal toevoegen mislukt.';
}

if (isset($_POST['delete_zaal'])) {
    $ok = $zaal->verwijderZaal($_POST['zaal_id']);
    $melding = $ok ? 'Zaal verwijderd.' : 'Zaal verwijderen mislukt.';
}

// update zaal
if (isset($_POST['update_zaal'])) {
    $ok = $zaal->wijzigZaal($_POST['zaal_id'], $_POST['zaal_naam'], $_POST['zaal_plaatsen']);
    $melding = $ok ? 'Zaal bijgewerkt.' : 'Zaal update mislukt.';
}

// Medewerker CRUD
if (isset($_POST['add_medewerker'])) {
    $ok = $medewerker->voegMedewerkerToe($_POST['medewerker_naam'], $_POST['medewerker_functie']);
    $melding = $ok ? 'Medewerker toegevoegd.' : 'Toevoegen mislukt.';
}

if (isset($_POST['delete_medewerker'])) {
    $ok = $medewerker->verwijderMedewerker($_POST['medewerker_id']);
    $melding = $ok ? 'Medewerker verwijderd.' : 'Verwijderen mislukt.';
}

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
// Zalen for admin UI
$zalen = $zaal->toonAlleZalen();
// reservation counts per zaal
$resPerZaal = $locatie->getReserveringenPerZaal();
// medewerkers
$medewerkers = $medewerker->toonAlleMedewerkers();

require 'account.php';
?>
