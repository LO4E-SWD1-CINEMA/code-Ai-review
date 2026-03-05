<?php
require_once 'database.php';

// Film class
class Film extends Database
{
    public function getAll($limit = 15)
    {
        $stmt = $this->conn->prepare("SELECT * FROM films LIMIT ?");
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM films WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

// Voorstelling class
class Voorstelling extends Database
{
    public function getByFilmId($filmId)
    {
        $stmt = $this->conn->prepare("
            SELECT v.id, v.datum, v.tijd, z.naam AS zaal
            FROM voorstellingen v
            JOIN zalen z ON v.zaal_id = z.id
            WHERE v.film_id = ?
            ORDER BY v.datum, v.tijd
        ");
        $stmt->execute([$filmId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
{
    $stmt = $this->conn->prepare("
        SELECT v.id, v.datum, v.tijd, z.naam AS zaal
        FROM voorstellingen v
        JOIN zalen z ON v.zaal_id = z.id
        WHERE v.id = ?
    ");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

}

// Reservering class
class Reservering extends Database
{
    public function plaats($gebruikerId, $voorstellingId, $aantal)
    {
        $stmt = $this->conn->prepare("
            INSERT INTO reserveringen (gebruiker_id, voorstelling_id, aantal_tickets)
            VALUES (?, ?, ?)
        ");
        $stmt->execute([$gebruikerId, $voorstellingId, $aantal]);
    }
}

class Auth extends Database
{
    public function register($naam, $email, $wachtwoord, $rol)
    {
        $stmt = $this->conn->prepare("SELECT * FROM gebruikers WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->rowCount() > 0) {
            return "Email bestaat al!";
        }
        $hash = password_hash($wachtwoord, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare("INSERT INTO gebruikers (naam, email, wachtwoord, rol) VALUES (?, ?, ?, ?)");
        $stmt->execute([$naam, $email, $hash, $rol]);
        return "Registratie succesvol!";
    }
    public function login($loginInput, $wachtwoord)
    {
        $stmt = $this->conn->prepare("SELECT * FROM gebruikers WHERE email = ? OR naam = ?");
        $stmt->execute([$loginInput, $loginInput]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
       if ($user && password_verify($wachtwoord, $user['wachtwoord'])) {
    $_SESSION['id'] = $user['id'];
    $_SESSION['naam'] = $user['naam'];
    $_SESSION['rol'] = $user['rol'];
    $_SESSION['email'] = $user['email']; // <-- belangrijk voor ticket email
    return true;

        } else {
            return false;
        }
    }
}
$auth = new Auth();
if (isset($_POST['register'])) {
    $naam = $_POST['naam'];
    $email = $_POST['email'];
    $wachtwoord = $_POST['wachtwoord'];
    $rol = $_POST['rol'];
    $melding = $auth->register($naam, $email, $wachtwoord, $rol);
}
if (isset($_POST['login'])) {
    $loginInput = $_POST['email'];
    $wachtwoord = $_POST['wachtwoord'];
    $loginSucces = $auth->login($loginInput, $wachtwoord);
    if ($loginSucces) {
        header("Location: index.php");
        exit;
    } else {
        $melding = "Naam/Email of wachtwoord verkeerd!";
    }
}

require_once 'Database.php';
class Search extends Database
{
    public function __construct()
    {
        parent::__construct();
    }
    public function searchMovies($keyword)
    {
        $sql = "SELECT * FROM films WHERE titel LIKE :kw OR beschrijving LIKE :kw";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':kw' => "%$keyword%"]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
} 
if (isset($_GET['keyword'])) {
    $keyword = $_GET['keyword'];
    $search = new Search();
    $results = $search->searchMovies($keyword);
   if (!empty($results)) {
    foreach ($results as $movie) {
        echo "<div class='movie'> 
                <h3><a href='film.php?id={$movie['id']}'>{$movie['titel']}</a></h3> 
                <p>{$movie['beschrijving']}</p> 
              </div>";
    }
} else {
    echo "<div class='no-results'>No results found.</div>";
}

}
