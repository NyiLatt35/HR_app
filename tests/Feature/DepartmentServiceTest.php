<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DepartmentServiceTest extends TestCase
{
    use RefreshDatabase;

    /** @test create department*/
    public function create_department()
    {
        $response = $this->postJson('/api/departments', [
            'name' => 'Finance'
        ]);

        $response->assertStatus(201);

        $this->assertDatabaseHas('departments', [
            'name' => 'Finance'
        ]);
    }

    /** @test list department */
    public function list_departments()
    {
        $this->postJson('/api/departments', [
            'name' => 'HR'
        ]);

        $response = $this->getJson('/api/departments');

        $response->assertStatus(200)
                 ->assertJsonFragment([
                     'name' => 'HR'
                 ]);
    }
}
