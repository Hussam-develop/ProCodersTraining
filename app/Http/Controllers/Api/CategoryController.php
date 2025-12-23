<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use App\Traits\HandleResponseTrait;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CategoryController extends Controller
{
    use HandleResponseTrait;

    public function index()
    {
        $categories = Category::all();
        return $this->sendResponse(
            $categories,
            'Categories retrieved successfully',
            Response::HTTP_OK
        );
    }

    public function store(StoreCategoryRequest $request)
    {
        $category = Category::create($request->validated());

        return $this->sendResponse(
            $category,
            'Category created successfully',
            Response::HTTP_CREATED
        );
    }

    public function show(Category $category)
    {
        return $this->sendResponse(
            $category,
            'Category retrieved successfully',
            Response::HTTP_OK
        );
    }

    public function update(UpdateCategoryRequest $request, Category $category)
    {
        $category->update($request->validated());

        return $this->sendResponse(
            $category,
            'Category updated successfully',
            Response::HTTP_OK
        );
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return $this->sendResponse(
            [],
            'Category deleted successfully',
            Response::HTTP_NO_CONTENT
        );
    }

    public function categoriesWithPosts()
    {
        $categories = Category::with('posts')->get();

        return $this->sendResponse(
            $categories,
            'Categories with posts retrieved successfully',
            Response::HTTP_OK
        );
    }
}
