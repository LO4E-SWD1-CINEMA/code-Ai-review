<?php

require 'autoload.php';

//CODE APPIE
require 'profiel.php';
require 'header.php'; 

$auth = new Auth();
$melding = "";

if (isset($_POST['register'])) {
    $rol = isset($_POST['rol']) && $_POST['rol'] !== '' ? $_POST['rol'] : 'klant';
    
    $melding = $auth->register(
        $_POST['naam'],
        $_POST['email'],
        $_POST['wachtwoord'],
        'klant'
    );
}
//CODE APPIE
?>



<link rel="stylesheet" href="css/style.css">

<form id="form-container" method="post" action="">
    <h2>Registreer</h2>
    <input type="text" name="naam" placeholder="Naam" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="wachtwoord" placeholder="Wachtwoord" required>

    <button type="submit" name="register">Registreer</button>
    <p>Heb je al een account? <a href="login.php">Login hier</a></p>
    <?php if(!empty($melding)) echo "<p class='melding'>$melding</p>"; ?>
</form>
