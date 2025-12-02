<?php

use App\Models\User;
use App\Models\Appointment;
use Illuminate\Foundation\Testing\RefreshDatabase;

pest()->use(RefreshDatabase::class);

beforeEach(function () {
    $this->admin = User::factory()->create(['role' => 'admin']);
    $this->vet1 = User::factory()->create(['role' => 'vet']);
    $this->vet2 = User::factory()->create(['role' => 'vet']);

    $this->appointmentNoVet = Appointment::create([
        'person_name' => 'Maria',
        'email' => 'maria@email.com',
        'animal_name' => 'Riscas',
        'animal_type' => 'cat',
        'animal_age' => 3,
        'symptoms' => 'Come pouco',
        'date' => now()->add(1, 'day')->format('Y-m-d'),
        'period' => 'afternoon',
        'vet_id' => null,
    ]);

    $this->appointmentVet1 = Appointment::create([
        'person_name' => 'Sofia',
        'email' => 'sofia@email.com',
        'animal_name' => 'Bob',
        'animal_type' => 'hamster',
        'animal_age' => 2,
        'symptoms' => 'Perde muito pelo',
        'date' => now()->add(5, 'day')->format('Y-m-d'),
        'period' => 'morning',
        'vet_id' => $this->vet1->id,
    ]);

    $this->appointmentVet2 = Appointment::create([
        'person_name' => 'João',
        'email' => 'joão@email.com',
        'animal_name' => 'Toby',
        'animal_type' => 'dog',
        'animal_age' => 8,
        'symptoms' => 'Manca da pata direita da frente',
        'date' => now()->add(3, 'day')->format('Y-m-d'),
        'period' => 'afternoon',
        'vet_id' => $this->vet2->id,
    ]);
});

it('cannot index appointments without being authenticated', function () {
    $this->getJson('/api/appointments')
        ->assertStatus(401);
});

it('can create appointments without being authenticated', function () {
    $appointmentBody = [
        'person_name' => 'Mariana',
        'email' => 'mariana@email.com',
        'animal_name' => 'Snoopy',
        'animal_type' => 'dog',
        'animal_age' => 14,
        'symptoms' => 'Levar as vacinas',
        'date' => now()->add(1, 'day')->format('Y-m-d'),
        'period' => 'morning',
    ];

    $response = $this->postJson('/api/appointments', $appointmentBody)
        ->assertStatus(201);

    $response->assertJsonFragment([
        'person_name' => $appointmentBody['person_name'],
        'email' => $appointmentBody['email'],
        'animal_name' => $appointmentBody['animal_name'],
        'animal_type' => $appointmentBody['animal_type'],
        'animal_age' => $appointmentBody['animal_age'],
        'symptoms' => $appointmentBody['symptoms'],
        'date' => $appointmentBody['date'],
        'period' => $appointmentBody['period'],
    ]);

    $this->assertDatabaseHas('appointments', [
        'person_name' => $appointmentBody['person_name'],
        'email' => $appointmentBody['email'],
        'animal_name' => $appointmentBody['animal_name'],
        'animal_type' => $appointmentBody['animal_type'],
        'animal_age' => $appointmentBody['animal_age'],
        'symptoms' => $appointmentBody['symptoms'],
        'date' => $appointmentBody['date'],
        'period' => $appointmentBody['period'],
    ]);
});

it('cannot update appointment without being authenticated', function () {
    $appointmentBody = [
        'id' => $this->appointmentNoVet->id,
        'person_name' => $this->appointmentNoVet->person_name,
        'email' => $this->appointmentNoVet->email,
        'animal_name' => $this->appointmentNoVet->animal_name,
        'animal_type' => $this->appointmentNoVet->animal_type,
        'animal_age' => 10,
        'symptoms' => $this->appointmentNoVet->symptoms,
        'date' => $this->appointmentNoVet->date,
        'period' => $this->appointmentNoVet->period,
    ];

    $response = $this->postJson('/api/appointments/'.$appointmentBody['id'], $appointmentBody)
        ->assertStatus(405);

    $this->assertDatabaseHas('appointments', [
        'person_name' => $appointmentBody['person_name'],
        'email' => $appointmentBody['email'],
        'animal_name' => $appointmentBody['animal_name'],
        'animal_type' => $appointmentBody['animal_type'],
        'animal_age' => $this->appointmentNoVet->animal_age,
        'symptoms' => $appointmentBody['symptoms'],
        'date' => $appointmentBody['date'],
        'period' => $appointmentBody['period'],
    ]);
});

it('cannot delete appointment without being authenticated', function () {
    $response = $this->deleteJson('/api/appointments/'. $this->appointmentNoVet->id)
        ->assertStatus(401);

    $this->assertDatabaseHas('appointments', [
        'person_name' => $this->appointmentNoVet->person_name,
        'email' => $this->appointmentNoVet->email,
        'animal_name' => $this->appointmentNoVet->animal_name,
        'animal_type' => $this->appointmentNoVet->animal_type,
        'animal_age' => $this->appointmentNoVet->animal_age,
        'symptoms' => $this->appointmentNoVet->symptoms,
        'date' => $this->appointmentNoVet->date,
        'period' => $this->appointmentNoVet->period,
    ]);
});

it('admin can index appointments', function () {
    $response = $this->actingAs($this->admin)
        ->getJson('/api/appointments')
        ->assertStatus(200);
});

it('veterinaries can index appointments', function () {
    $response = $this->actingAs($this->vet1)
        ->getJson('/api/appointments')
        ->assertStatus(200);

    $response->assertJsonFragment([
        'person_name' => $this->appointmentVet1->person_name,
        'email' => $this->appointmentVet1->email,
        'animal_name' => $this->appointmentVet1->animal_name,
        'animal_type' => $this->appointmentVet1->animal_type,
        'animal_age' => $this->appointmentVet1->animal_age,
        'symptoms' => $this->appointmentVet1->symptoms,
        'date' => $this->appointmentVet1->date,
        'period' => $this->appointmentVet1->period,
        'vet_id' => $this->vet1->id,
    ]);

    $response = $this->actingAs($this->vet2)
        ->getJson('/api/appointments')
        ->assertStatus(200);

    $response->assertJsonFragment([
        'person_name' => $this->appointmentVet2->person_name,
        'email' => $this->appointmentVet2->email,
        'animal_name' => $this->appointmentVet2->animal_name,
        'animal_type' => $this->appointmentVet2->animal_type,
        'animal_age' => $this->appointmentVet2->animal_age,
        'symptoms' => $this->appointmentVet2->symptoms,
        'date' => $this->appointmentVet2->date,
        'period' => $this->appointmentVet2->period,
        'vet_id' => $this->vet2->id,
    ]);
});

it('veterinaries can index only their appointments', function () {
    $response = $this->actingAs($this->vet1)
        ->getJson('/api/appointments')
        ->assertStatus(200);

    $response->assertJsonFragment([
        'person_name' => $this->appointmentVet1->person_name,
        'email' => $this->appointmentVet1->email,
        'animal_name' => $this->appointmentVet1->animal_name,
        'animal_type' => $this->appointmentVet1->animal_type,
        'animal_age' => $this->appointmentVet1->animal_age,
        'symptoms' => $this->appointmentVet1->symptoms,
        'date' => $this->appointmentVet1->date,
        'period' => $this->appointmentVet1->period,
        'vet_id' => $this->vet1->id,
    ]);

    $response->assertJsonMissing([
        'id' => $this->appointmentVet2->id,
    ]);

    $response = $this->actingAs($this->vet2)
    ->getJson('/api/appointments')
    ->assertStatus(200);

    $response->assertJsonFragment([
        'person_name' => $this->appointmentVet2->person_name,
        'email' => $this->appointmentVet2->email,
        'animal_name' => $this->appointmentVet2->animal_name,
        'animal_type' => $this->appointmentVet2->animal_type,
        'animal_age' => $this->appointmentVet2->animal_age,
        'symptoms' => $this->appointmentVet2->symptoms,
        'date' => $this->appointmentVet2->date,
        'period' => $this->appointmentVet2->period,
        'vet_id' => $this->vet2->id,
    ]);

    $response->assertJsonMissing([
        'id' => $this->appointmentVet1->id,
    ]);
});
