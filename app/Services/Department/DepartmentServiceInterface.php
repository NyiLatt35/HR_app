<?php

namespace App\Services\Department;

use Illuminate\Database\Eloquent\Collection;

interface DepartmentServiceInterface
{
    public function list(): Collection;
}
