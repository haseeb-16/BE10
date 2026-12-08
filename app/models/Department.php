<?php
declare(strict_types=1);

class Department
{
    public function __construct(private PDO $pdo) {}

    public function all(): array
    {
        return $this->pdo->query('SELECT id, name, description, created_at FROM departments ORDER BY name')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM departments WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function create(string $name, string $description): void
    {
        $stmt = $this->pdo->prepare('INSERT INTO departments (name, description) VALUES (:name, :description)');
        $stmt->execute(['name' => $name, 'description' => $description]);
    }

    public function update(int $id, string $name, string $description): void
    {
        $stmt = $this->pdo->prepare('UPDATE departments SET name = :name, description = :description WHERE id = :id');
        $stmt->execute(['name' => $name, 'description' => $description, 'id' => $id]);
    }

    public function delete(int $id): bool
    {
        $check = $this->pdo->prepare('SELECT COUNT(*) FROM employees WHERE department_id = :id');
        $check->execute(['id' => $id]);
        if ((int)$check->fetchColumn() > 0) {
            return false;
        }
        $stmt = $this->pdo->prepare('DELETE FROM departments WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return true;
    }

    public function countAll(): int
    {
        return (int)$this->pdo->query('SELECT COUNT(*) FROM departments')->fetchColumn();
    }
}
