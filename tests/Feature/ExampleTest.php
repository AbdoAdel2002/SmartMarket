<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_homepage_is_accessible(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('MarketHub', false);
    }
}
