<?php
declare(strict_types=1);

class DepartmentController
{
    public function __construct(private PDO $pdo) {}

    public function validate(array $input): array
    {
        return validate_required($input, ['name' => 'Department name']);
    }
}
