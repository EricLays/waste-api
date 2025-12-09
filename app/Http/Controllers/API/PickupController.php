<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\{PickupStoreRequest, PickupScheduleRequest};
use App\Http\Resources\WasteResource;
use App\Services\WasteService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PickupController extends Controller
{
    public function __construct(private WasteService $service) {}

    public function store(PickupStoreRequest $req)
    {
        $waste = $this->service->createPickup($req->validated());
        return (new WasteResource($waste))->response()->setStatusCode(201);
    }

    public function index(Request $req)
    {
        $list = $this->service->list($req->only('status','type','household_id','per_page'));
        return WasteResource::collection($list);
    }

    public function schedule(string $id, PickupScheduleRequest $req)
    {
        $waste = $this->service->schedule($id, Carbon::parse($req->pickup_date));
        return new WasteResource($waste);
    }

    public function complete(string $id)
    {
        $waste = $this->service->complete($id);
        return new WasteResource($waste);
    }

    public function cancel(string $id)
    {
        $waste = $this->service->cancel($id);
        return new WasteResource($waste);
    }
}
