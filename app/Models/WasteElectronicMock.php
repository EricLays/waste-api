<?php

use App\Models\WasteElectronic;
use App\Repositories\Contracts\WasteRepository;
use App\Services\PaymentService;
use App\Services\WasteService;
use Illuminate\Validation\ValidationException;

it('requires safety_check before scheduling electronic waste', function () {
    // In-memory model
    $w = new WasteElectronic();
    $w->fill([
        'household_id' => 'H1',
        'type'         => 'electronic',
        'status'       => 'pending',
        'safety_check' => false,
    ]);
    $w->_id = 'W1';

    // Mock repo: no DB calls
    $repo = mock(WasteRepository::class)->makePartial();
    $repo->shouldReceive('find')->with('W1')->andReturn($w);
    $repo->shouldReceive('save')->andReturn($w);

    $pay = mock(PaymentService::class)->makePartial();

    $service = new WasteService($repo, $pay);

    expect(fn () => $service->schedule('W1', now()))
        ->toThrow(ValidationException::class);
});
