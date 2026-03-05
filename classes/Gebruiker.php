<?php
require_once __DIR__ . '/../autoload.php';

class Gebruiker extends Auth
{
    public $id;
    public $email;
    public $naam;
    public $isLoggedIn = false;
    public $isRegistered = false;

    public function toonGebruiker($id)
    {
        $stmt = $this->conn->prepare("SELECT id, naam, email, rol FROM gebruikers WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function wijzigPassword($id, $nieuwWachtwoord)
    {
        $hash = password_hash($nieuwWachtwoord, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare("UPDATE gebruikers SET wachtwoord = ? WHERE id = ?");
        return $stmt->execute([$hash, $id]);
    }

    public function verwijderGebruiker($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM gebruikers WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function maakGebruiker($naam, $email, $wachtwoord, $rol = 'klant')
    {
        $res = $this->register($naam, $email, $wachtwoord, $rol);
        if ($res === "Registratie succesvol!") {
            $this->isRegistered = true;
            return true;
        }
        return $res;
    }

    public function inloggen($loginInput, $wachtwoord)
    {
        $ok = $this->login($loginInput, $wachtwoord);
        if ($ok) {
            $this->isLoggedIn = true;
            return true;
        }
        return false;
    }

    public function uitloggen()
    {
        $this->logout();
        $this->isLoggedIn = false;
        return true;
    }

    public function wijzigRegistratie($id, $naam, $email)
    {
        $stmt = $this->conn->prepare("UPDATE gebruikers SET naam = ?, email = ? WHERE id = ?");
        return $stmt->execute([$naam, $email, $id]);
    }

    public function wijzigGebruiker($id, array $velden)
    {
        if (empty($velden)) return false;
        $sets = [];
        $values = [];
        foreach ($velden as $k => $v) {
            $sets[] = "$k = ?";
            $values[] = $v;
        }
        $values[] = $id;
        $sql = "UPDATE gebruikers SET " . implode(', ', $sets) . " WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($values);
    }
}
