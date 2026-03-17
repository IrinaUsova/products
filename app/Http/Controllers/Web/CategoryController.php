<?php

namespace App\Http\Controllers\Web;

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
        $categories = $this->categoriesRepository->getAllWithPaginate(30);
        return view('categories', compact('categories'));
    }

    public function show(Request $request, int $id)
    {
        return response()->json($this->categoriesRepository->find($id));
    }

    public function store(CategoryStoreRequest $request)
    {
        $this->categoriesRepository->store($request->validated());
        return redirect(route('categories.index'));
    }

    public function update(CategoryUpdateRequest $request, int $id)
    {
        $this->categoriesRepository->update($id, $request->validated());
        return redirect(route('categories.index'));
    }

    public function destroy(Request $request, int $id)
    {
        $this->categoriesRepository->destroy($id);
        return response()->json('OK');
    }
}
