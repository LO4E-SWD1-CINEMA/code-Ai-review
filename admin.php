<?php

require_once __DIR__ . '/Auth.php';


class Admin extends Auth
{
    public function createUser($naam, $email, $wachtwoord, $rol)
    {
        if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
            return "Niet toegestaan!";
        }
        return $this->register($naam, $email, $wachtwoord, $rol);
    }

    public function getAllUsers()
    {
        if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
            return [];
        }
        $stmt = $this->conn->query("SELECT id, naam, email, rol FROM gebruikers");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function deleteUser($id)
    {
        if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
            return false;
        }
        $stmt = $this->conn->prepare("DELETE FROM gebruikers WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function updateUser($id, $naam, $email, $rol)
    {
        if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
            return false;
        }
        $stmt = $this->conn->prepare("UPDATE gebruikers SET naam = ?, email = ?, rol = ? WHERE id = ?");
        return $stmt->execute([$naam, $email, $rol, $id]);
    }
}
?>
