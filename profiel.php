<?php

require_once 'database.php';


// --------------------------
// Basis Auth class voor klanten
// --------------------------
class Auth extends Database {

    public function register($naam, $email, $wachtwoord, $rol = 'klant') {
        $stmt = $this->conn->prepare("SELECT id FROM gebruikers WHERE email = ?");
        $stmt->execute([$email]);
        if($stmt->rowCount() > 0){
            return "Email bestaat al!";
        }

        $hash = password_hash($wachtwoord, PASSWORD_DEFAULT);

        $stmt = $this->conn->prepare("
            INSERT INTO gebruikers (naam, email, wachtwoord, rol)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$naam, $email, $hash, $rol]);

        return "Registratie succesvol!";
    }

    public function login($loginInput, $wachtwoord) {
        $stmt = $this->conn->prepare("
            SELECT * FROM gebruikers WHERE email = ? OR naam = ?
        ");
        $stmt->execute([$loginInput, $loginInput]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if($user && password_verify($wachtwoord, $user['wachtwoord'])){
            $_SESSION['id'] = $user['id'];
            $_SESSION['naam'] = $user['naam'];
            $_SESSION['rol'] = $user['rol'];
            return true;
        }
        return false;
    }

    public function getProfile($userId) {
        $stmt = $this->conn->prepare("SELECT id, naam, email, rol FROM gebruikers WHERE id = ?");
        $stmt->execute([$userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function logout() {
        session_destroy();
        return true;
    }
}

// ------------------------------------
// Admin class met extra functionaliteiten
class Admin extends Auth {

    public function createUser($naam, $email, $wachtwoord, $rol) {
        if(!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin'){
            return "Niet toegestaan!";
        }
        return $this->register($naam, $email, $wachtwoord, $rol);
    }

    public function getAllUsers() {
        if(!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin'){
            return [];
        }
        $stmt = $this->conn->query("SELECT id, naam, email, rol FROM gebruikers");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function deleteUser($id) {
        if(!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin'){
            return false;
        }
        $stmt = $this->conn->prepare("DELETE FROM gebruikers WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function updateUser($id, $naam, $email, $rol) {
        if(!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin'){
            return false;
        }
        $stmt = $this->conn->prepare("
            UPDATE gebruikers SET naam = ?, email = ?, rol = ? WHERE id = ?
        ");
        return $stmt->execute([$naam, $email, $rol, $id]);
    }
}



?>





