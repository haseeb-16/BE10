<?php
declare(strict_types=1);

class EmployeeController
{
    public function __construct(private PDO $pdo) {}

    public function validate(array $input): array
    {
        $errors = validate_required($input, [
            'name' => 'Name', 'email' => 'Email', 'position' => 'Position',
            'salary' => 'Salary', 'department_id' => 'Department'
        ]);
        if (!empty($input['email']) && !valid_email((string)$input['email'])) $errors['email'] = 'Enter a valid email address.';
        if (isset($input['salary']) && (!is_numeric($input['salary']) || (float)$input['salary'] < 0)) $errors['salary'] = 'Salary must be a non-negative number.';
        if (isset($input['department_id']) && filter_var($input['department_id'], FILTER_VALIDATE_INT) === false) $errors['department_id'] = 'Select a valid department.';
        elseif (!empty($input['department_id']) && !(new Department($this->pdo))->find((int)$input['department_id'])) $errors['department_id'] = 'Selected department does not exist.';
        return $errors;
    }

    public function payload(array $input): array
    {
        return [
            'name' => trim((string)$input['name']),
            'email' => trim((string)$input['email']),
            'phone' => trim((string)($input['phone'] ?? '')),
            'position' => trim((string)$input['position']),
            'salary' => (float)$input['salary'],
            'department_id' => (int)$input['department_id'],
        ];
    }
}
