<?php


namespace App\Repositories\Contracts;

use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\Category;

interface CategoryRepositoryInterface
{
    public function paginate(int $perPage = 10);
    public function create(array $data): Category;
    public function update(Category $category, array $data): Category;
    public function delete(Category $category): void;
    public function withPosts(int $perPage = 10);
}
