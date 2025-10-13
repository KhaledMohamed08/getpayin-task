<?php

namespace App\Http\Controllers;

use App\helpers\ApiResponse;
use App\Http\Requests\StoreHoldRequest;
use App\Http\Requests\UpdateHoldRequest;
use App\Http\Resources\HoldResource;
use App\Models\Hold;
use App\Services\HoldService;

class HoldController extends Controller
{
    public function __construct(protected HoldService $holdService)
    {}
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreHoldRequest $request)
    {
        $hold = $this->holdService->create($request->validated());
        return ApiResponse::success(new HoldResource($hold), 'Hold created successfully', 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Hold $hold)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Hold $hold)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateHoldRequest $request, Hold $hold)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Hold $hold)
    {
        //
    }
}
