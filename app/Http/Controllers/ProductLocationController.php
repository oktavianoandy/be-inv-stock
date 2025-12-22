<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductLocation\ProductLocationRequest;
use App\Services\ProductLocationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ProductLocationController extends Controller
{
    public function __construct(
        protected ProductLocationService $productLocationService
    ) {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        Log::info('attemp to get products location data', ['query_params' => $request->query()]);

        $result = $this->productLocationService->getAll($request);
        Log::info('get products data success');
        return response()->json([
            'message' => 'Data retrieved successfully!',
            'data' => $result
        ], 200);
    }

    public function indexByProduct(Request $request, string $productId): JsonResponse
    {
        Log::info('attemp to get products location data by product', ['query_params' => $request->query()]);

        $result = $this->productLocationService->getAllByProductId($request, $productId);
        Log::info('get products data by product success');
        return response()->json([
            'message' => 'Data retrieved successfully!',
            'data' => $result
        ], 200);
    }

    public function indexByLocation(Request $request, string $location): JsonResponse
    {
        Log::info('attemp to get products location data by location', ['query_params' => $request->query()]);

        $result = $this->productLocationService->getAllByLocationId($request, $location);
        Log::info('get products data success  by location');
        return response()->json([
            'message' => 'Data retrieved successfully!',
            'data' => $result
        ], 200);
    }

    public function select(Request $request): JsonResponse
    {
        Log::info('attemp to get select products location data', ['query_params' => $request->query()]);

        $result = $this->productLocationService->getAllSelect($request);
        Log::info('get select products location data success');
        return response()->json([
            'message' => 'Data retrieved successfully!',
            'data' => $result
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductLocationRequest $request): JsonResponse
    {
        Log::info('attemp to store a product location', ['input' => $request->validated()]);

        $this->productLocationService->doStore($request->validated(), $request->user()->id);
        Log::info('store a product location success');
        return response()->json([
            'message' => "Data saved successfully!",
        ], 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        Log::info('attemp to delete one product location data', ['id' => $id]);
        $this->productLocationService->deleteProductLocation($id);

        Log::info('delete one product location data success');
        return response()->json([
            'message' => "Data deleted successfully!",
        ], 200);
    }
}
