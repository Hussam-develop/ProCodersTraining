<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Post;
use App\Traits\HandleResponseTrait;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PostController extends Controller
{
    use HandleResponseTrait;

    public function index()
    {
        return $this->sendResponse(
            Post::all(),
            'Posts retrieved successfully',
            Response::HTTP_OK
        );
    }

    public function store(StorePostRequest $request)
    {
        $post = Post::create($request->validated());

        return $this->sendResponse(
            $post,
            'Post created successfully',
            Response::HTTP_CREATED
        );
    }

    public function show(Post $post)
    {
        return $this->sendResponse(
            $post,
            'Post retrieved successfully',
            Response::HTTP_OK
        );
    }

    public function update(UpdatePostRequest $request, Post $post)
    {
        $post->update($request->validated());

        return $this->sendResponse(
            $post,
            'Post updated successfully',
            Response::HTTP_OK
        );
    }

    public function destroy(Post $post)
    {
        $post->delete();

        return $this->sendResponse(
            [],
            'Post deleted successfully',
            Response::HTTP_NO_CONTENT
        );
    }
}
