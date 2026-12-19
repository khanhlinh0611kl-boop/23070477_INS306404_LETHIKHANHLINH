<?php
class ProductModel {
    public function __construct(private PDO $db) {}
    public function count(string $search = '', int $categoryId = 0): int {
        $sql = 'SELECT COUNT(*) FROM products WHERE name LIKE ?';
        $params = ['%' . $search . '%'];
        if ($categoryId > 0) { $sql .= ' AND category_id = ?'; $params[] = $categoryId; }
        $stmt = $this->db->prepare($sql); $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }
    public function paginate(int $page, int $perPage, string $search = '', int $categoryId = 0): array {
        $sql = 'SELECT p.*, c.name AS category_name FROM products p
                LEFT JOIN categories c ON c.id = p.category_id WHERE p.name LIKE ?';
        $params = ['%' . $search . '%'];
        if ($categoryId > 0) { $sql .= ' AND p.category_id = ?'; $params[] = $categoryId; }
        $sql .= ' ORDER BY p.created_at DESC LIMIT ? OFFSET ?';
        $params[] = $perPage; $params[] = ($page - 1) * $perPage;
        $stmt = $this->db->prepare($sql);
        foreach ($params as $i => $value) {
            $type = is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR;
            $stmt->bindValue($i + 1, $value, $type);
        }
        $stmt->execute();
        return $stmt->fetchAll();
    }
    public function find(int $id): ?array {
        $stmt = $this->db->prepare('SELECT p.*, c.name AS category_name FROM products p
            LEFT JOIN categories c ON c.id = p.category_id WHERE p.id = ?');
        $stmt->execute([$id]); return $stmt->fetch() ?: null;
    }
    public function create(array $d): int {
        $stmt = $this->db->prepare('INSERT INTO products (name, description, price, category_id, image)
            VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$d['name'], $d['description'], $d['price'], $d['category_id'] ?: null, $d['image']]);
        return (int)$this->db->lastInsertId();
    }
    public function update(int $id, array $d): void {
        $stmt = $this->db->prepare('UPDATE products SET name=?, description=?, price=?, category_id=?, image=? WHERE id=?');
        $stmt->execute([$d['name'], $d['description'], $d['price'], $d['category_id'] ?: null, $d['image'], $id]);
    }
    public function delete(int $id): void {
        $stmt = $this->db->prepare('DELETE FROM products WHERE id = ?');
        $stmt->execute([$id]);
    }
}
