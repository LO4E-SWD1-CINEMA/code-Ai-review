<?php
session_start();


if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

require 'autoload.php';
require 'Mailer.php';


$reserveringObj = new Reservering();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
 
    if (isset($_POST['update_tickets'])) {
        $reserveringId = (int)$_POST['reservering_id'];
        $nieuwAantal = (int)$_POST['nieuw_aantal'];

     
        $reserveringObj->updateTickets($reserveringId, $nieuwAantal);

   
        $stmt = $reserveringObj->conn->prepare("
            SELECT v.datum, v.tijd, z.naam AS zaal, f.titel AS film
            FROM reserveringen r
            JOIN voorstellingen v ON r.voorstelling_id = v.id
            JOIN films f ON v.film_id = f.id
            JOIN zalen z ON v.zaal_id = z.id
            WHERE r.id = ?
        ");
        $stmt->execute([$reserveringId]);
        $voorstelling = $stmt->fetch(PDO::FETCH_ASSOC);

     
        $mailer = new Mailer();
        $mailer->sendTicketConfirmation($_SESSION['email'], $voorstelling, $nieuwAantal, $voorstelling['film']);

        header("Location: MijnReserveringenFront.php"); 
        exit;
    }


    if (isset($_POST['annuleer_reservering'])) {
        $reserveringId = (int)$_POST['reservering_id'];
        $reserveringObj->annuleer($reserveringId);

        header("Location: MijnReserveringenFront.php"); 
        exit;
    }

}

$mijnReserveringen = $reserveringObj->getByGebruiker($_SESSION['id']);
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Mijn Reserveringen</title>
    <link rel="stylesheet" href="style.css">
        <link rel="icon" href="Images/conifav.png" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>

<?php include 'header.php'; ?>

<h2 id="HH_reserveringenTitel">Mijn Reserveringen</h2>

<div class="HH_reserveringenContainer">
    <?php if(count($mijnReserveringen) > 0): ?>
        <?php foreach($mijnReserveringen as $res): ?>
            <div class="HH_reserveringBalk <?= ($res['status'] == 'geannuleerd') ? 'HH_geannuleerd' : '' ?>">
                <span class="HH_reserveringFilmTitel"><?= htmlspecialchars($res['titel']) ?></span>
                <span class="HH_reserveringDetails"><?= $res['datum'] ?> <?= $res['tijd'] ?> - Zaal: <?= htmlspecialchars($res['zaal']) ?></span>
                <span class="HH_reserveringTickets">Tickets: <?= $res['aantal_tickets'] ?></span>
                <span class="HH_reserveringStatus">Status: <?= htmlspecialchars($res['status']) ?></span>
                <form method="POST" class="HH_reserveringForm">
                    <input type="hidden" name="reservering_id" value="<?= $res['id'] ?>">

                    <?php if($res['status'] != 'geannuleerd'): ?>
                        <input type="number" name="nieuw_aantal" min="1" max="10" value="<?= $res['aantal_tickets'] ?>" required>
                        <button type="submit" name="update_tickets">Wijzig</button>
                        <button type="submit" name="annuleer_reservering">Annuleer</button>
                    <?php else: ?>
              
                    <?php endif; ?>
                </form>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p id="HH_geenReserveringen">Je hebt nog geen reserveringen.</p>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
