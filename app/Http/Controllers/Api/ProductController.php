<?php

namespace App\Http\Controllers\Api;


use App\DTO\ProductDTO;
use App\Http\Requests\Product\ProductStoreRequest;
use App\Http\Requests\Product\ProductUpdateRequest;
use App\Services\ProductService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

class ProductController extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    private ProductService $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }
    public function index(Request $request)
    {
        return response()->json($this->productService->getAll());
    }

    public function show(Request $request, int $id)
    {
        return response()->json($this->productService->find($id));
    }

    public function store(ProductStoreRequest $request)
    {
       $productDto = ProductDTO::formRequest($request);
       return response()->json($this->productService->store($productDto));
    }

    public function update(ProductUpdateRequest $request, int $id)
    {
        $productDto = ProductDTO::formRequest($request);
        return response()->json($this->productService->update($productDto, $id));
    }

    public function destroy(int $id)
    {
        $this->productService->destroy($id);
        return response()->json('OK');
    }
}
