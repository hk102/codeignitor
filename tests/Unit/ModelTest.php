<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User; // Example model

class ModelTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_creates_a_model_instance()
    {
        // Arrange
        $user = User::factory()->make();

        // Assert
        $this->assertInstanceOf(User::class, $user);
    }

    /** @test */
    public function it_persists_model_to_database()
    {
        // Arrange
        $user = User::factory()->create();

        // Act
        $found = User::find($user->id);

        // Assert
        $this->assertNotNull($found);
        $this->assertEquals($user->email, $found->email);
    }

    /** @test */
    public function it_fails_to_find_nonexistent_model()
    {
        // Act
        $found = User::find(999999);

        // Assert
        $this->assertNull($found);
    }
}
