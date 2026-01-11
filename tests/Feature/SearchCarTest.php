<?php

use App\Models\Car;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('GET /api/cars/car/{name} returns cars matching name', function () {
    Car::factory()->create(['Name' => 'Toyota Corolla']);
    Car::factory()->create(['Name' => 'Toyota Camry']);
    Car::factory()->create(['Name' => 'Honda Civic']);

    $response = $this->get('/api/cars/car/Toyota');

    $response->assertStatus(200)
             ->assertJsonCount(2);
});

test('GET /api/cars/car/{name} returns 404 if no car matches', function () {
    $response = $this->get('/api/cars/car/NonExistent');
    $response->assertStatus(404);
});
