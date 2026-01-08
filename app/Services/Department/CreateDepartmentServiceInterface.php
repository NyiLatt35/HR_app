<?php

namespace App\Services\Department;

use App\Models\Department;

interface CreateDepartmentServiceInterface
{
    public function create(array $data): Department;
}