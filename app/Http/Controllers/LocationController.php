<?php

namespace App\Http\Controllers;

use App\Http\Requests\Location\LocationRequest;
use App\Services\LocationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LocationController extends Controller
{
    public function __construct(
        protected LocationService $locationService
    ) {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        Log::info('attemp to get location data', ['query_params' => $request->query()]);

        $result = $this->locationService->getAllLocations($request);
        Log::info('get location data success');
        return response()->json([
            'message' => 'Data retrieved successfully!',
            'data' => $result
        ], 200);
    }

    public function select(Request $request): JsonResponse
    {
        Log::info('attemp to get select location data', ['query_params' => $request->query()]);

        $result = $this->locationService->getSelectLocation($request);
        Log::info('get select location data success');
        return response()->json([
            'message' => 'Data retrieved successfully!',
            'data' => $result
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(LocationRequest $request): JsonResponse
    {
        Log::info('attemp to store a location', ['input' => $request->validated()]);

        $result = $this->locationService->doStore($request->validated());
        Log::info('store a location success');
        return response()->json([
            'message' => "Data {$request->kode_produk} saved successfully!",
            'data' => $result
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        Log::info('attemp to get one location data', ['id' => $id]);

        $result = $this->locationService->getOneById($id);
        Log::info('get one location data success');
        return response()->json([
            'message' => 'Data retrieved successfully!',
            'data' => $result
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(LocationRequest $request, string $id): JsonResponse
    {
        Log::info('attemp to update a location', ['input' => $request->validated(), 'id' => $id]);

        $result = $this->locationService->doUpdate($request->validated(), $id);
        Log::info('update a location success');
        return response()->json([
            'message' => "Data {$result['kode_lokasi']} updated successfully!",
            'data' => $result
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        Log::info('attemp to delete one location data', ['id' => $id]);
        $result = $this->locationService->deleteProduct($id);

        Log::info('delete one location data success');
        return response()->json([
            'message' => "Data {$result} deleted successfully!",
        ], 200);
    }
}
