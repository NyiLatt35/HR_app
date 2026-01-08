<?php

namespace App\Services\Department;

use App\Models\Department;

class CreateDepartmentService implements CreateDepartmentServiceInterface
{
    public function create(array $data): Department
    {
        return Department::create($data);
    }
}
