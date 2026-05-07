<?php

namespace Tests\Feature;

use App\Models\ClientProject;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientProjectApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_returns_projects(): void
    {
        ClientProject::factory()->create([
            'name' => 'Reporting API',
            'client_name' => 'Data Works',
        ]);

        $response = $this->getJson('/api/client-projects');

        $response
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Reporting API')
            ->assertJsonPath('data.0.client_name', 'Data Works');
    }

    public function test_api_can_create_project(): void
    {
        $response = $this->postJson('/api/client-projects', [
            'name' => 'Booking API',
            'client_name' => 'City Clinic',
            'contact_email' => 'admin@cityclinic.test',
            'status' => 'in_progress',
            'priority' => 'medium',
            'deadline' => '2026-07-15',
            'progress' => 40,
            'summary' => 'Expose booking records for a front-end appointment calendar.',
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('data.name', 'Booking API');

        $this->assertDatabaseHas('client_projects', [
            'name' => 'Booking API',
            'client_name' => 'City Clinic',
        ]);
    }
}
