<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActorTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function prompt_endpoint_returns_message(): void
    {
        $this->getJson('/api/actors/prompt-validation')
             ->assertOk()
             ->assertJsonStructure(['message']);
    }

    /** @test */
    public function store_endpoint_validates_required_fields(): void
    {
        $this->post('/actors', [])
             ->assertSessionHasErrors(['email', 'description']);
    }
}