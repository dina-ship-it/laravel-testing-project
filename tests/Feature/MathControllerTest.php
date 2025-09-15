<?php

namespace Tests\Feature;

use Tests\TestCase;

class MathControllerTest extends TestCase {
    /** @test */
    public function it_can_add_two_numbers_from_controller() {
        $response = $this->get('/add?a=5&b=7');

        // Debug tambahan untuk memastikan
        $response->dump();

        $response->assertStatus(200);
        $response->assertJson([
            'result' => 12,
        ]);
    }
}
