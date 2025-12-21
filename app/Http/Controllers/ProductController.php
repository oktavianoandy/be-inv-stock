<?php

namespace App\Http\Controllers;

use App\Http\Requests\Product\ProductRequest;
use App\Services\ProductService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    public function __construct(
        protected ProductService $productService
    ) {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        Log::info('attemp to get products data', ['query_params' => $request->query()]);

        $result = $this->productService->getAllProducts($request);
        Log::info('get products data success');
        return response()->json([
            'message' => 'Data retrieved successfully!',
            'data' => $result
        ], 200);
    }

    public function select(Request $request): JsonResponse
    {
        Log::info('attemp to get select products data', ['query_params' => $request->query()]);

        $result = $this->productService->getSelectProducts($request);
        Log::info('get select products data success');
        return response()->json([
            'message' => 'Data retrieved successfully!',
            'data' => $result
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductRequest $request): JsonResponse
    {
        Log::info('attemp to store a product', ['input' => $request->validated()]);

        $result = $this->productService->doStore($request->validated());
        Log::info('store a product success');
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
        Log::info('attemp to get one product data', ['id' => $id]);

        $result = $this->productService->getOneById($id);
        Log::info('get one product data success');
        return response()->json([
            'message' => 'Data retrieved successfully!',
            'data' => $result
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProductRequest $request, string $id): JsonResponse
    {
        Log::info('attemp to update a product', ['input' => $request->validated(), 'id' => $id]);

        $result = $this->productService->doUpdate($request->validated(), $id);
        Log::info('update a product success');
        return response()->json([
            'message' => "Data {$result['kode_produk']} updated successfully!",
            'data' => $result
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        Log::info('attemp to delete one product data', ['id' => $id]);
        $result = $this->productService->deleteProduct($id);

        Log::info('delete one product data success');
        return response()->json([
            'message' => "Data {$result} deleted successfully!",
        ], 200);
    }
}
