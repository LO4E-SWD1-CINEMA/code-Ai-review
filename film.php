<?php

session_start();
require 'autoload.php';
require 'Mailer.php';


if (!isset($_GET['id'])) die("Geen film geselecteerd.");

$filmId = (int)$_GET['id'];
$filmObj = new Film();
$voorstellingObj = new Voorstelling();
$reserveringObj = new Reservering();


$film = $filmObj->getById($filmId);
if (!$film) die("Film niet gevonden.");


$voorstellingen = $voorstellingObj->getByFilmId($filmId);


$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['id'])) die("Je moet ingelogd zijn om tickets te reserveren.");

    $voorstellingId = (int)$_POST['voorstelling_id'];
    $aantal = (int)$_POST['aantal_tickets'];


    $reserveringObj->plaats($_SESSION['id'], $voorstellingId, $aantal);
    $success = "Reservering geplaatst!";


    $voorstelling = $voorstellingObj->getById($voorstellingId);
    $gebruikerEmail = $_SESSION['email'];

    $mailer = new Mailer();
    $mailer->sendTicketConfirmation($gebruikerEmail, $voorstelling, $aantal, $film['titel']);
}

?>

<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title><?php echo htmlspecialchars($film['titel']); ?></title>
</head>

<body class="FilmBg00">
    <?php include 'header.php'; ?>

    <main class="film-detail" id="filmDetailPage">

        <h1><?php echo htmlspecialchars($film['titel']); ?></h1>
        <div class="film-info">
            <img src="<?php echo !empty($film['afbeelding']) ? 'images/' . $film['afbeelding'] : 'images/default.jpg'; ?>"
                alt="<?php echo htmlspecialchars($film['titel']); ?>"
                class="film-image"
                id="filmDetailPoster">

            <div class="film-beschrijving">
                <p><?php echo nl2br(htmlspecialchars($film['beschrijving'])); ?></p>

                <?php if ($success) echo "<p class='success'>$success</p>"; ?>

                <form method="POST">
                    <label for="voorstelling">Kies een voorstelling:</label>
                    <select name="voorstelling_id" id="voorstelling" required>
                        <?php if (!empty($voorstellingen)): ?>
                            <?php foreach ($voorstellingen as $v): ?>
                                <option value="<?php echo htmlspecialchars($v['id']); ?>">
                                    <?php echo htmlspecialchars($v['datum'] . " " . $v['tijd'] . " - " . $v['zaal']); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <option value="">Geen voorstellingen beschikbaar</option>
                        <?php endif; ?>
                    </select>


                    <label for="aantal">Aantal tickets:</label>
                    <input type="number" name="aantal_tickets" id="aantal" min="1" max="10" value="1" required>

                    <button type="submit">Bestel ticket</button>
                </form>
            </div>
        </div>
    </main>


</body>


<?php include 'footer.php'; ?>

<?php
//code appie
class class_Film {
    public $id;
    public $naam;
    public $genre;
    public $locatie;
    public $datum;
    public $image;
 
    public function __construct($naam, $id, $genre, $locatie, $datum, $image) {
        $this->id = $id;
        $this->naam = $naam;
        $this->genre = $genre;
        $this->locatie = $locatie;
        $this->datum = $datum;
        $this->image = $image;
    }
 

public function filmBox() {
    echo "
    <div class='fp-film-card'>
        <img src='{$this->image}' alt='{$this->naam}' class='fp-film-img'>

        <div class='fp-film-info'>
            <h3>{$this->naam}</h3>
            <p><strong>Genre:</strong> {$this->genre}</p>
            <p><strong>Locatie:</strong> {$this->locatie}</p>
            <p><strong>Datum:</strong> {$this->datum}</p>
        </div>
    </div>";
}



}
//code appie
?>