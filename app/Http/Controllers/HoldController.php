<?php

namespace App\Http\Controllers;

use App\helpers\ApiResponse;
use App\Http\Requests\StoreHoldRequest;
use App\Http\Resources\HoldResource;
use App\Services\HoldService;

class HoldController extends Controller
{
    public function __construct(protected HoldService $holdService)
    {}
    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreHoldRequest $request)
    {
        $hold = $this->holdService->create($request->validated());
        return ApiResponse::success(new HoldResource($hold), 'Hold created successfully', 201);
    }
}
