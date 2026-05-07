<?php

namespace Tests\Feature;

use App\Models\ClientProject;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientProjectTest extends TestCase
{
    use RefreshDatabase;

    public function test_project_list_can_be_viewed(): void
    {
        ClientProject::factory()->create([
            'name' => 'Customer Portal',
            'client_name' => 'Acme Studio',
        ]);

        $response = $this->get(route('client-projects.index'));

        $response
            ->assertOk()
            ->assertSee('Customer Portal')
            ->assertSee('Acme Studio');
    }

    public function test_project_can_be_created(): void
    {
        $response = $this->post(route('client-projects.store'), [
            'name' => 'Inventory Dashboard',
            'client_name' => 'Green Supply',
            'contact_email' => 'hello@greensupply.test',
            'status' => 'planning',
            'priority' => 'high',
            'deadline' => '2026-06-30',
            'progress' => 15,
            'summary' => 'Track stock levels, purchase requests, and supplier follow ups.',
        ]);

        $project = ClientProject::first();

        $response->assertRedirect(route('client-projects.show', $project));
        $this->assertDatabaseHas('client_projects', [
            'name' => 'Inventory Dashboard',
            'client_name' => 'Green Supply',
            'progress' => 15,
        ]);
    }

    public function test_project_validation_rejects_invalid_email(): void
    {
        $response = $this->from(route('client-projects.create'))
            ->post(route('client-projects.store'), [
                'name' => 'Support Center',
                'client_name' => 'Desk Team',
                'contact_email' => 'not-an-email',
                'status' => 'planning',
                'priority' => 'medium',
                'progress' => 10,
                'summary' => 'A help desk for customer support requests.',
            ]);

        $response
            ->assertRedirect(route('client-projects.create'))
            ->assertSessionHasErrors('contact_email');
    }
}
