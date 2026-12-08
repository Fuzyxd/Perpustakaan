<?php

namespace Tests\Feature;

use App\Models\User;
<<<<<<< HEAD
use Illuminate\Foundation\Testing\RefreshDatabase;
=======
>>>>>>> db9d30c781b83baee09ac7607ded767536616067
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_guest_is_redirected_to_login(): void
    {
        $this->get('/')
            ->assertRedirect(route('login'));
    }

    public function test_an_authenticated_user_is_redirected_to_dashboard(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/')
            ->assertRedirect(route('dashboard'));
    }
}
