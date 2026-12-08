<?php
declare(strict_types=1);

class Employee
{
    public function __construct(private PDO $pdo) {}

    public function paginate(string $search, int $departmentId, int $limit, int $offset): array
    {
        $where = [];
        $params = [];

        if ($search !== '') {
            $where[] = '(e.name LIKE :search_name OR e.email LIKE :search_email OR e.position LIKE :search_position)';
            $term = '%' . $search . '%';
            $params['search_name'] = $term;
            $params['search_email'] = $term;
            $params['search_position'] = $term;
        }
        if ($departmentId > 0) {
            $where[] = 'e.department_id = :department_id';
            $params['department_id'] = $departmentId;
        }

        $sqlWhere = $where ? ' WHERE ' . implode(' AND ', $where) : '';
        $sql = 'SELECT e.*, d.name AS department_name
                FROM employees e
                LEFT JOIN departments d ON d.id = e.department_id' . $sqlWhere . '
                ORDER BY e.id DESC LIMIT :limit OFFSET :offset';

        $stmt = $this->pdo->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function countFiltered(string $search, int $departmentId): int
    {
        $where = [];
        $params = [];
        if ($search !== '') {
            $where[] = '(name LIKE :search_name OR email LIKE :search_email OR position LIKE :search_position)';
            $term = '%' . $search . '%';
            $params += ['search_name' => $term, 'search_email' => $term, 'search_position' => $term];
        }
        if ($departmentId > 0) {
            $where[] = 'department_id = :department_id';
            $params['department_id'] = $departmentId;
        }
        $sql = 'SELECT COUNT(*) FROM employees' . ($where ? ' WHERE ' . implode(' AND ', $where) : '');
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM employees WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $data): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO employees (name, email, phone, position, salary, department_id)
             VALUES (:name, :email, :phone, :position, :salary, :department_id)'
        );
        $stmt->execute($data);
    }

    public function update(int $id, array $data): void
    {
        $data['id'] = $id;
        $stmt = $this->pdo->prepare(
            'UPDATE employees SET name=:name, email=:email, phone=:phone, position=:position,
             salary=:salary, department_id=:department_id WHERE id=:id'
        );
        $stmt->execute($data);
    }

    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM employees WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public function countAll(): int
    {
        return (int)$this->pdo->query('SELECT COUNT(*) FROM employees')->fetchColumn();
    }
}
