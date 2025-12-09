<?php

use App\Models\WasteElectronic;
use App\Repositories\Mongo\MongoWasteRepository;
use App\Services\PaymentService;
use App\Services\WasteService;
use Illuminate\Validation\ValidationException;

it('requires safety_check before scheduling electronic waste', function() {
    $repo = new MongoWasteRepository();
    $pay  = mock(PaymentService::class)->makePartial();
    $service = new WasteService($repo, $pay);

    $w = $repo->create(['household_id'=>'H1','type'=>'electronic','status'=>'pending','safety_check'=>false]);

    expect(fn() => $service->schedule((string)$w->_id, now()))->toThrow(ValidationException::class);
});
