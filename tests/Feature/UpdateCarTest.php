<?php

use App\Models\Car;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('PUT /api/cars/{id} updates an existing car', function () {
    $car = Car::factory()->create(['Name' => 'Old Name']);

    $response = $this->putJson("/api/cars/{$car->id}", [
        'Name' => 'New Name'
    ]);

    $response->assertStatus(200)
             ->assertJsonPath('Name', 'New Name');

    $this->assertDatabaseHas('cars', [
        'id' => $car->id,
        'Name' => 'New Name'
    ]);
});

test('PUT /api/cars/{id} returns 404 if car not found', function () {
    $response = $this->putJson('/api/cars/999', ['Name' => 'New Name']);
    $response->assertStatus(404);
});
