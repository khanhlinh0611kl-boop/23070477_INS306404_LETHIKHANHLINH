<?php
declare(strict_types=1);

class UserModel {
    public function __construct(private PDO $db) {}
    public function create(string $username, string $email, string $passwordHash): int {
        $s=$this->db->prepare('INSERT INTO users (username,email,password) VALUES (?,?,?)');
        $s->execute([$username,$email,$passwordHash]); return (int)$this->db->lastInsertId();
    }
    public function findByLogin(string $login): ?array {
        $s=$this->db->prepare('SELECT * FROM users WHERE username=? OR email=? LIMIT 1');
        $s->execute([$login,$login]); return $s->fetch() ?: null;
    }
    public function findByUsername(string $username): ?array {
        $s=$this->db->prepare('SELECT * FROM users WHERE username=?'); $s->execute([$username]); return $s->fetch() ?: null;
    }
    public function findByEmail(string $email): ?array {
        $s=$this->db->prepare('SELECT * FROM users WHERE email=?'); $s->execute([$email]); return $s->fetch() ?: null;
    }
    public function findById(int $id): ?array {
        $s=$this->db->prepare('SELECT id,username,email,created_at,password FROM users WHERE id=?');
        $s->execute([$id]); return $s->fetch() ?: null;
    }
    public function updateEmail(int $id,string $email): void {
        $s=$this->db->prepare('UPDATE users SET email=? WHERE id=?'); $s->execute([$email,$id]);
    }
    public function updatePassword(int $id,string $hash): void {
        $s=$this->db->prepare('UPDATE users SET password=? WHERE id=?'); $s->execute([$hash,$id]);
    }
    public function setRememberToken(int $id,string $hash): void {
        $s=$this->db->prepare('UPDATE users SET remember_token=? WHERE id=?'); $s->execute([$hash,$id]);
    }
    public function findByRememberHash(string $hash): ?array {
        $s=$this->db->prepare('SELECT * FROM users WHERE remember_token=? LIMIT 1');
        $s->execute([$hash]); return $s->fetch() ?: null;
    }
    public function clearRememberToken(int $id): void {
        $s=$this->db->prepare('UPDATE users SET remember_token=NULL WHERE id=?'); $s->execute([$id]);
    }
}
