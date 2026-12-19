<?php

namespace App\Models;

use PDO;

class ContactModel extends Model
{
    public const GROUPS = ['Gia đình', 'Bạn bè', 'Cơ quan', 'Khác', 'Chung'];

    public function getAll(string $search = '', string $orderCol = 'created_at', string $orderDir = 'DESC'): array
    {
        $allowedCols = [
            'name'       => 'name',
            'email'      => 'email',
            'phone'      => 'phone',
            'group_name' => 'group_name',
            'created_at' => 'created_at',
        ];
        $col = $allowedCols[$orderCol] ?? 'created_at';
        $dir = strtoupper($orderDir) === 'ASC' ? 'ASC' : 'DESC';

        $sql = 'SELECT id, name, email, phone, group_name, notes, created_at, updated_at FROM contacts';
        $params = [];

        if ($search !== '') {
            $sql .= ' WHERE name LIKE :q_name OR email LIKE :q_email';
            $like = '%' . $search . '%';
            $params[':q_name']  = $like;
            $params[':q_email'] = $like;
        }

        $sql .= " ORDER BY {$col} {$dir}, id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, name, email, phone, group_name, notes, created_at, updated_at
             FROM contacts WHERE id = :id LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ?: null;
    }

    public function emailExists(string $email, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $stmt = $this->db->prepare('SELECT id FROM contacts WHERE email = :email AND id <> :id LIMIT 1');
            $stmt->execute([':email' => $email, ':id' => $excludeId]);
        } else {
            $stmt = $this->db->prepare('SELECT id FROM contacts WHERE email = :email LIMIT 1');
            $stmt->execute([':email' => $email]);
        }

        return (bool) $stmt->fetch();
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO contacts (name, email, phone, group_name, notes)
             VALUES (:name, :email, :phone, :group_name, :notes)'
        );

        return $stmt->execute([
            ':name'       => $data['name'],
            ':email'      => $data['email'],
            ':phone'      => $data['phone'],
            ':group_name' => $data['group_name'],
            ':notes'      => $data['notes'],
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE contacts
             SET name = :name, email = :email, phone = :phone, group_name = :group_name, notes = :notes
             WHERE id = :id'
        );

        return $stmt->execute([
            ':id'         => $id,
            ':name'       => $data['name'],
            ':email'      => $data['email'],
            ':phone'      => $data['phone'],
            ':group_name' => $data['group_name'],
            ':notes'      => $data['notes'],
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM contacts WHERE id = :id');
        $stmt->execute([':id' => $id]);

        return $stmt->rowCount() > 0;
    }
}
