<?php

namespace Tests\Repository;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Repositories\UserRepository; // Example repository
use App\Models\User;

class UserRepositoryTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_finds_a_user_by_id()
    {
        // Arrange
        $user = User::factory()->create();
        $repo = new UserRepository();

        // Act
        $found = $repo->find($user->id);

        // Assert
        $this->assertInstanceOf(User::class, $found);
        $this->assertEquals($user->id, $found->id);
    }

    /** @test */
    public function it_returns_null_for_nonexistent_user()
    {
        // Arrange
        $repo = new UserRepository();

        // Act
        $found = $repo->find(999999);

        // Assert
        $this->assertNull($found);
    }
}
