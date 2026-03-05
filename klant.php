
<?php

include 'header.php'; 
require 'Profiel.php';


$auth = new Auth();

// Alleen ingelogde klanten
if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit;
}

$profile = $auth->getProfile($_SESSION['id']);



$auth = new Auth();
$melding = "";

// Handle Register
if (isset($_POST['register'])) {
    $melding = $auth->register(
        $_POST['naam'],
        $_POST['email'],
        $_POST['wachtwoord'],
        $_POST['rol']
    );
}

// Handle Login
if (isset($_POST['login'])) {
    $loginSucces = $auth->login($_POST['email'], $_POST['wachtwoord']);

    if ($loginSucces) {
        header("Location: index.php");
        exit;
    } else {
        $melding = "Naam/Email of wachtwoord verkeerd!";
    }
}

?>



<style>
    /* Algemene opmaak voor het profiel */
    .profile-page-title {
        text-align: center;
        margin-top: 30px;
        font-size: 2.2rem;
        font-weight: 700;
        color: #31bb71; /* Groene accentkleur */
        border-bottom: 3px solid #f0f0f0;
        padding-bottom: 15px;
        margin-bottom: 40px;
    }

    .profile-card {
        max-width: 500px;
        margin: 0 auto;
        padding: 30px;
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08); /* Zachte schaduw */
        border-top: 5px solid #1b1db5; /* Blauwe accentlijn */
    }

    .profile-card p {
        margin: 15px 0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
        border-bottom: 1px dashed #eee;
    }

    /* Styling voor de labels (Naam, Email, Rol) */
    .profile-card strong {
        font-weight: 600;
        color: #555;
        font-size: 1.05rem;
    }

    /* Styling voor de waarden van het profiel */
    .profile-value {
        font-weight: 700;
        color: #222;
        font-size: 1.1rem;
        background-color: #f7f7f7;
        padding: 5px 10px;
        border-radius: 6px;
    }
</style>


<h1 class="profile-page-title">Mijn Profiel</h1>

<div class="profile-card">
    <p><strong>Naam:</strong> <span class="profile-value"><?= htmlspecialchars($profile['naam']) ?></span></p>
    <p><strong>Email:</strong> <span class="profile-value"><?= htmlspecialchars($profile['email']) ?></span></p>
    <p><strong>Rol:</strong> <span class="profile-value"><?= htmlspecialchars($profile['rol']) ?></span></p>
</div>