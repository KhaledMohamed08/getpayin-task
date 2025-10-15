<?php

namespace App\Http\Controllers;

use App\helpers\ApiResponse;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(protected ProductService $productService)
    {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = $this->productService->all();
        
        return ApiResponse::success(ProductResource::collection($products), 'Products retrieved successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return ApiResponse::success(new ProductResource($product), 'Product retrieved successfully');
    }
}
