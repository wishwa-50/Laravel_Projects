<?php

namespace Tests\Feature;

use Database\Seeders\UserSeeder;



it('logs in using the seeded user', function () {
    $this->seed(UserSeeder::class);

    $response = $this->post('/api/v1/login', [
        'email' => 'admin@sytem.com',
        'password' => '123',
    ]);

    $response->assertOk();
    $response->assertJsonStructure([
        'data' => [
            'token',
            'name',
            'email',
        ]
    ]);
});
