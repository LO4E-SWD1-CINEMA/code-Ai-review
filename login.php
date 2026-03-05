<?php
require 'verwerk.php';
?>

<link rel="stylesheet" href="style.css">

<form id="form-container" method="post" action="">
    <h2>Login</h2>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="wachtwoord" placeholder="Wachtwoord" required>
    <button type="submit" name="login">Login</button>
    <p>Heb je nog geen account? <a href="register.php">Registreer hier</a></p>
    <?php if(isset($melding)) echo "<p class='melding'>$melding</p>"; ?>
</form>

