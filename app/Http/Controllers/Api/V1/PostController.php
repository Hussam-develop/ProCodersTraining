<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Post\UpdatePostRequest;
use App\Http\Requests\Post\StorePostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use App\Services\PostService;
use App\Traits\HandleResponseTrait;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PostController extends Controller
{
    public function __construct(
        protected PostService $postService
    ) {}
    use HandleResponseTrait;

    public function index()
    {
        $posts = $this->postService->getPaginatedPosts();

        return $this->sendResponse(PostResource::collection($posts), 'كل المنشورات', Response::HTTP_OK);
    }

    public function store(StorePostRequest $request)
    {
        $post = $this->postService->createPost($request->validated());

        return $this->sendResponse(new PostResource($post), 'تم انشاء المنشور بنجاح', Response::HTTP_CREATED);
    }

    public function show(Post $post)
    {
        return $this->sendResponse(new PostResource($post), 'تفاصبل المنشور', Response::HTTP_OK);
    }

    public function update(UpdatePostRequest $request, Post $post)
    {

        $post = $this->postService->updatePost($post, $request->validated());
        return $this->sendResponse(new PostResource($post), 'تم تعديل المنشور بنجاح', Response::HTTP_OK);
    }

    public function destroy(Post $post)
    {
        $this->postService->deletePost($post);

        return $this->sendResponse([], 'تم حذف المنشور بنجاح', Response::HTTP_NO_CONTENT);
    }
}
