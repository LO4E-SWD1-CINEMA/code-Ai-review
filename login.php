<?php
session_start();

require 'autoload.php';




include 'header.php'; 


$auth = new Auth();
$melding = "";

if (isset($_POST['login'])) {
    $loginSucces = $auth->login($_POST['email'], $_POST['wachtwoord']);

    if ($loginSucces) {
        header("Location: index.php");
        exit;
    } else {
        $melding = "Naam/Email of wachtwoord verkeerd!";
    }
}

//code appie

?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
        <link rel="icon" href="Images/conifav.png" type="image/png">
</head>
<body>





<?php if(!empty($melding)): ?>
    <p class="melding"><?= htmlspecialchars($melding) ?></p>
<?php endif; ?>

<form id="HFf_" method="post" action="">
    <h2>Login</h2>
    <input type="text" name="email" placeholder="Email of naam" required>
    <input type="password" name="wachtwoord" placeholder="Wachtwoord" required>
    <button type="submit" name="login">Login</button>
    <p>Heb je nog geen account? <a href="register.php">Registreer hier</a></p>
    
    <script>
window.onload = () => {
    document.getElementById('HFf_').classList.add('show');
};
</script>

</form>
</body>
</html>
