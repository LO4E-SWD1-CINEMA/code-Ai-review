<?php
require_once 'profiel.php';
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

?>

<link rel="stylesheet" href="css/style.css">

<?php if(!empty($melding)): ?>
    <p class="melding"><?= htmlspecialchars($melding) ?></p>
<?php endif; ?>

<form id="form-container" method="post" action="">
    <h2>Login</h2>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="wachtwoord" placeholder="Wachtwoord" required>
    <button type="submit" name="login">Login</button>
    <p>Heb je nog geen account? <a href="register.php">Registreer hier</a></p>
    
    <script>
window.onload = () => {
    document.getElementById('form-container').classList.add('show');
};
</script>

</form>

