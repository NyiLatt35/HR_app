<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Department\CreateRequest;
use App\Models\Department;
use App\Services\Department\{
    CreateDepartmentServiceInterface,
    DepartmentServiceInterface
};


class DepartmentController extends Controller
{
    private CreateDepartmentServiceInterface $createService;
    private DepartmentServiceInterface $departmentService;

    public function __construct(
    CreateDepartmentServiceInterface $createService,
    DepartmentServiceInterface $departmentService
    ) {
        $this->createService = $createService;
        $this->departmentService = $departmentService;
    }

   public function index()
    {
        return response()->json([
            'success' => true,
            'data' => $this->departmentService->list()
        ]);
    }

    public function store(CreateRequest $request)
    {
        $department = $this->createService->create($request->validated());

        return response()->json([
            'success' => true,
            'data' => $department
        ], 201);
    }

}