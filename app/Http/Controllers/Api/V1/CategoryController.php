<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Category\StoreCategoryRequest;
use App\Http\Requests\Category\UpdateCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use App\Services\CategoryService;
use App\Traits\HandleResponseTrait;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CategoryController extends Controller
{
    use HandleResponseTrait;

    public function __construct(
        protected CategoryService $categoryService
    ) {}

    public function index()
    {
        $categories = $this->categoryService->getPaginatedCategories();
        return $this->sendResponse(CategoryResource::collection($categories), 'كل الاقسم الموجودة', Response::HTTP_OK);
    }

    public function store(StoreCategoryRequest $request)
    {
        $category = $this->categoryService->createCategory($request->validated());

        return $this->sendResponse(new CategoryResource($category), 'تم إنشاء القسم نجاح', Response::HTTP_CREATED);
    }

    public function show(Category $category)
    {
        return $this->sendResponse(new CategoryResource($category), 'بيانات القسم', Response::HTTP_OK);
    }

    public function update(UpdateCategoryRequest $request, Category $category)
    {
        $category = $this->categoryService->updateCategory($category, $request->validated());
        return $this->sendResponse(new CategoryResource($category), 'تم تعديل بيانات القسم بنجاح', Response::HTTP_OK);
    }

    
    public function destroy(Category $category)
    {
        $this->categoryService->deleteCategory($category);

        return $this->sendResponse([], 'تم حذف القسم بنجاح', Response::HTTP_NO_CONTENT);
    }


    public function categoriesWithPosts()
    {
        $categories = $this->categoryService->getCategoriesWithPosts();

        return $this->sendResponse(CategoryResource::collection($categories), 'الاقسام مع المنشورات', Response::HTTP_OK);
    }


}
