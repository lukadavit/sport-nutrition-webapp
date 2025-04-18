<?php

// Gère la création et la connexion des utilisateurs
require_once __DIR__ . '/../../php/Database.php';

class Security extends Database
{
    public function __construct()
    {
        parent::__construct();
        $this->db->exec('CREATE TABLE IF NOT EXISTS user (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            email TEXT NOT NULL UNIQUE,
            passphrase TEXT NOT NULL
        )');
    }

    public function signIn(string $email, string $passphrase): void
    {
        $stmt = $this->db->prepare("INSERT INTO user (email, passphrase) VALUES (:email, :passphrase)");
        $stmt->bindValue(':email', $email);
        $stmt->bindValue(':passphrase', $passphrase);
        $stmt->execute();
    }

    public function login(string $email, string $passphrase): bool
    {
        $stmt = $this->db->prepare("SELECT id, passphrase FROM user WHERE email = :email");
        $stmt->bindValue(':email', $email);
        $stmt->execute();
        $data = $stmt->fetch();

        if (!$data || !password_verify($passphrase, $data['passphrase'])) {
            return false;
        }

        $_SESSION['id'] = $data['id'];
        $_SESSION['isLogged'] = true;
        return true;
    }
}
