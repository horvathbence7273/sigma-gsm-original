<?php

namespace Tests\Feature;

use App\Models\Manufacturer;
use App\Models\Phone;
use App\Models\Role;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SigmaTest extends TestCase
{
    
    use RefreshDatabase;

    public function setUp():void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }
    public function test_tables_get_loaded(): void
    {
        Sanctum::actingAs(
            User::factory()->create(),
            ['*']
        );
        $response = $this->get('/api/users');
        $response->assertStatus(200);
        $response = $this->get('/api/services');
        $response->assertStatus(200);
        $response = $this->get('/api/phones');
        $response->assertStatus(200);
    }
    public function test_get_correct_first_id(): void
    {
        Sanctum::actingAs(
            User::factory()->create(),
            ['*']
        );
        $response = $this->getJson('/api/services');
        $response->assertJsonPath("data.0.id", 13); //13 since it gets readded.
        
    }
    public function test_get_correct_first_price(): void
    {
        Sanctum::actingAs(
            User::factory()->create(),
            ['*']
        );
        $response = $this->getJson('/api/services');
        $response->assertJsonPath("data.0.price", '149.99');
    }

    public function test_post_to_services(): void
    {
        
        $response = $this->postJson("api/services", [

            "name" => 'Backplate Replacement',
            "description" => 'Replacing cracked or broken backplates.',
            "price" => 99.99,
            "estimated_time" => 60
        ]);

        $response->dump();

        $response->assertStatus(401);

        
        $userAdmin = User::factory()->create([
            "role" => "admin"
        ]);

        $response = $this->actingAs($userAdmin)->postJson("api/services", [
            "name" => 'Backplate Replacement',
            "description" => 'Replacing cracked or broken backplates.',
            "price" => 99.99,
            "estimated_time" => 60
        ]);
        $response->assertStatus(201);
    }

}
