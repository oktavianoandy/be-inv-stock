<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductMutation\ProductMutationRequest;
use App\Services\ProductMutationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ProductMutationController extends Controller
{
    public function __construct(
        protected ProductMutationService $productMutationService
    ) {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        Log::info('attemp to get products mutation data', ['query_params' => $request->query()]);

        $result = $this->productMutationService->getAllMutation($request);
        Log::info('get products mutation data success');
        return response()->json([
            'message' => 'Data retrieved successfully!',
            'data' => $result
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductMutationRequest $request)
    {
        Log::info('attemp to store a product mutation', ['input' => $request->validated()]);

        $this->productMutationService->doStore($request->validated(), $request->user()->id);
        Log::info('store a product mutation success');
        return response()->json([
            'message' => "Data saved successfully!",
        ], 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        Log::info('attemp to delete one product mutation data', ['id' => $id]);
        $this->productMutationService->deleteMutation($request, $id);

        Log::info('delete one product mutation data success');
        return response()->json([
            'message' => "Data deleted successfully!",
        ], 200);
    }
}
