<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\Appointment;

pest()->use(RefreshDatabase::class);

beforeEach(function () {
    $this->admin = User::factory()->create(['role' => 'admin']);
    $this->vet = User::factory()->create(['role' => 'vet']);

    $this->appointment = Appointment::create([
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
});

it('cannot assign appointment to veterinary without being authenticated', function () {
    $this->postJson('/api/appointments/'. $this->appointment->id.'/assign-vet', ['vet_id' => $this->vet->id])
        ->assertStatus(401);
});

it('veterinary cannot assign appointment', function () {
    $this->actingAs($this->vet)->postJson('/api/appointments/'. $this->appointment->id.'/assign-vet', ['vet_id' => $this->vet->id])
        ->assertStatus(403);
});

it('admin can assign appointment', function () {
    $this->actingAs($this->admin)->postJson('/api/appointments/'. $this->appointment->id.'/assign-vet', ['vet_id' => $this->vet->id])
        ->assertStatus(200);

    $this->assertDatabaseHas('appointments', [
        'id' => $this->appointment->id,
        'person_name' => 'Maria',
        'email' => 'maria@email.com',
        'animal_name' => 'Riscas',
        'animal_type' => 'cat',
        'animal_age' => 3,
        'symptoms' => 'Come pouco',
        'date' => now()->add(1, 'day')->format('Y-m-d'),
        'period' => 'afternoon',
        'vet_id' => $this->vet->id,
    ]);
});
