<?php
class AccountModel
{
    public function __construct(private PDO $db) {}

    public function getAccountByUsername(string $username)
    {
        $query = $this->db->prepare('SELECT id, username, password, role FROM account WHERE username = ?');
        $query->execute([$username]);
        return $query->fetch(PDO::FETCH_ASSOC);
    }

    public function save(string $username, string $fullname, string $password): bool
    {
        $query = $this->db->prepare(
            'INSERT INTO account (username, fullname, password) VALUES (?, ?, ?)
             ON CONFLICT (username) DO NOTHING RETURNING id'
        );
        $query->execute([$username, $fullname, password_hash($password, PASSWORD_DEFAULT)]);
        return $query->fetchColumn() !== false;
    }
}
