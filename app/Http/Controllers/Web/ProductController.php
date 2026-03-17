<?php

namespace App\Http\Controllers\Web;


use App\DTO\ProductDTO;
use App\Http\Requests\Product\ProductStoreRequest;
use App\Http\Requests\Product\ProductUpdateRequest;
use App\Repositories\CategoryRepository;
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
    private CategoryRepository $categoriesRepository;

    public function __construct(ProductService $productService, CategoryRepository $categoriesRepository)
    {
        $this->productService = $productService;
        $this->categoriesRepository = $categoriesRepository;
    }
    public function index(Request $request)
    {
        $products = $this->productService->getAllWithPagination(false,6);
        return view('products', ['products' => $products]);
    }

    public function show(Request $request, int $id)
    {
        $product = $this->productService->findWithCategories($id, true);
        $categories = $this->categoriesRepository->getAll();
        return view('product', ['product' => $product, 'categories' => $categories]);
    }
    public function showPageStore(Request $request)
    {
        $categories = $this->categoriesRepository->getAll();
        return view('newProduct', ['categories' => $categories]);
    }

    public function store(ProductStoreRequest $request)
    {
       $productDto = ProductDTO::formRequest($request);
       $this->productService->store($productDto);
       return redirect(route('products.index'));
    }

    public function update(ProductUpdateRequest $request, int $id)
    {
        $productDto = ProductDTO::formRequest($request);
        $this->productService->update($productDto, $id);
        return redirect(route('products.index'));
    }

    public function destroy(int $id)
    {
        $this->productService->destroy($id);
        return response()->json('OK');
    }
}
