<?php

namespace App\Http\Controllers;

use App\Services\CategoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CategoryController extends Controller
{

    public function __construct(
        protected CategoryService $categoryService
    ) {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        Log::info('attemp to get category data', ['query_params' => $request->query()]);

        $result = $this->categoryService->getDropdownCategory($request);
        Log::info('get category data success');
        return response()->json([
            'message' => 'Data retrieved successfully!',
            'data' => $result
        ], 200);
    }
}
