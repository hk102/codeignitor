<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;

class UserControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_returns_a_successful_user_list_response()
    {
        // Arrange
        User::factory()->count(3)->create();

        // Act
        $response = $this->getJson('/api/users');

        // Assert
        $response->assertStatus(200)
                 ->assertJsonStructure([
                     '*' => ['id', 'name', 'email']
                 ]);
    }

    /** @test */
    public function it_creates_a_user_via_post()
    {
        // Arrange
        $data = [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'secret',
        ];

        // Act
        $response = $this->postJson('/api/users', $data);

        // Assert
        $response->assertStatus(201)
                 ->assertJsonFragment(['email' => 'test@example.com']);
        $this->assertDatabaseHas('users', ['email' => 'test@example.com']);
    }

    /** @test */
    public function it_fails_to_create_user_with_invalid_data()
    {
        // Arrange
        $data = [
            'name' => '',
            'email' => 'not-an-email',
            'password' => '',
        ];

        // Act
        $response = $this->postJson('/api/users', $data);

        // Assert
        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['name', 'email', 'password']);
    }
}
