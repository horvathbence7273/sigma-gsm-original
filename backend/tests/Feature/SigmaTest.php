<?php

namespace Tests\Feature;

use App\Models\User;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SigmaTest extends TestCase
{
    

    public function setUp():void
    {
        parent::setUp();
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

        
        $userAdmin = User::find(1);

        $response = $this->actingAs($userAdmin)->postJson("api/services", [
            "name" => 'Backplate Replacement',
            "description" => 'Replacing cracked or broken backplates.',
            "price" => 99.99,
            "estimated_time" => 60
        ]);
        $response->assertStatus(201);

        $this->assertDatabaseHas('services', [
            'name' => 'Backplate Replacement'
        ]);
    }
    public function test_post_to_service_user(): void
    {
        $response = $this->postJson("api/service_user", [
            "user_id" => 5,
            "service_id" => 3,
            "phone_name" => "sigmaphone"
        ]);

        $response->dump();

        $response->assertStatus(201);
    }
    public function test_post_to_phone_user(): void
    {
        $response = $this->postJson("api/phone_user", [
            "user_id" => 3,
            "phone_id" => 8,
        ]);

        $response->dump();

        $response->assertStatus(201);
    }
    public function test_phone_user_returns_correct_phone_id(): void
    {
        Sanctum::actingAs(
            User::factory()->create(),
            ['*']
        );
        $response = $this->getJson('/api/phone_user');

        $response->assertStatus(200);

        $response->assertJsonPath('data.0.phone.id', 8);
    }
    public function test_service_user_returns_correct_user_and_service_ids(): void
    {
        Sanctum::actingAs(
            User::factory()->create(),
            ['*']
        );

        $response = $this->getJson('/api/service_user');

        $response->assertStatus(200);

        $response->assertJsonPath('data.0.user.id', 5);

        $response->assertJsonPath('data.0.service.id', 3);
    }

}
