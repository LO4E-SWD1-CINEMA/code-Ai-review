<?php
require __DIR__ . '/../autoload.php';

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
            $_SESSION['email'] = $user['email']; 
            return true;
        } else {
            return false;
        }
    }

    public function logout()
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start(); 
        }
        session_unset();    
        session_destroy();  
        return true;
    }
}
?>
