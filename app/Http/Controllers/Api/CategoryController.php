<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Category\CategoryStoreRequest;
use App\Http\Requests\Category\CategoryUpdateRequest;
use App\Repositories\CategoryRepository;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

class CategoryController extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;
    private CategoryRepository $categoriesRepository;

    public function __construct(CategoryRepository $categoriesRepository)
    {
        $this->categoriesRepository = $categoriesRepository;
    }
    public function index(Request $request)
    {
        return response()->json($this->categoriesRepository->getAll());
    }

    public function show(Request $request, int $id)
    {
        return response()->json($this->categoriesRepository->find($id));
    }

    public function store(CategoryStoreRequest $request)
    {
        return response()->json($this->categoriesRepository->store($request->validated()));
    }

    public function update(CategoryUpdateRequest $request, int $id)
    {
        return response()->json($this->categoriesRepository->update($id, $request->validated()));
    }

    public function destroy(Request $request, int $id)
    {
        $this->categoriesRepository->destroy($id);
        return response()->json('OK');
    }
}
