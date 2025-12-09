<?php

use App\Models\Household;
use App\Models\Payment;
use Illuminate\Testing\Fluent\AssertableJson;

it('creates, schedules, completes pickup and generates payment', function () {
    $household = Household::create(['owner_name'=>'Eric','address'=>'Jl. Mawar']);
    // No unpaid payment initially

    $create = $this->postJson('/api/pickups', [
        'household_id' => (string) $household->_id,
        'type' => 'plastic',
    ])->assertCreated();

    $pickupId = $create->json('data.id');

    $this->putJson("/api/pickups/{$pickupId}/schedule", ['pickup_date' => now()->addDay()->toISOString()])
        ->assertOk();

    $this->putJson("/api/pickups/{$pickupId}/complete")->assertOk();

    // Auto payment pending created
    expect(Payment::where('household_id', (string)$household->_id)->where('status','pending')->exists())->toBeTrue();
});
