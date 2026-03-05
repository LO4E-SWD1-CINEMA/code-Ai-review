<?php

require 'autoload.php';

?>

<link rel="stylesheet" href="style.css">

<form id="form-container" method="post" action="">
    <h2>Register</h2>
    <input type="text" name="naam" placeholder="Naam" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="wachtwoord" placeholder="Wachtwoord" required>

    <button type="submit" name="register">Registreer</button>
    <p>Heb je al een account? <a href="login.php">Login hier</a></p>
    <?php if(isset($melding)) echo "<p class='melding'>$melding</p>"; ?>
</form>
