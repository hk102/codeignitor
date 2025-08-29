<?php

namespace Tests\Integration;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Services\UserService; // Example service
use App\Models\User;

class ServiceLayerTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_creates_a_user_via_service()
    {
        // Arrange
        $service = new UserService();
        $data = [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'secret',
        ];

        // Act
        $user = $service->createUser($data);

        // Assert
        $this->assertInstanceOf(User::class, $user);
        $this->assertDatabaseHas('users', ['email' => 'test@example.com']);
    }

    /** @test */
    public function it_fails_to_create_user_with_invalid_data()
    {
        // Arrange
        $service = new UserService();
        $data = [
            'name' => '',
            'email' => 'not-an-email',
            'password' => '',
        ];

        // Act & Assert
        $this->expectException(\Illuminate\Validation\ValidationException::class);
        $service->createUser($data);
    }
}
