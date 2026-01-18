<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateArticleRequest;
use App\Http\Requests\UpdateArticleRequest;
use App\Http\Resources\ArticleResource;
use App\Services\ArticleService;
use App\Traits\ApiResponse;

class ArticleController extends Controller
{
    use ApiResponse;

    protected ArticleService $articleService;

    public function __construct(ArticleService $articleService)
    {
        $this->articleService = $articleService;
    }

    public function index()
    {
        $articles = $this->articleService->list(10);
        return $this->success(ArticleResource::collection($articles));
    }

    public function show(string $uuid)
    {
        $article = $this->articleService->findByUuid($uuid);

        if (!$article) {
            return $this->error('Article not found', 404);
        }

        return $this->success($article);
    }

    public function store(CreateArticleRequest $request)
    {
        $article = $this->articleService->create($request->validated());
        return $this->success($article, 'Article created', 201);
    }

    public function update(UpdateArticleRequest $request, string $uuid)
    {
        $article = $this->articleService->findByUuid($uuid);
        if (!$article) {
            return $this->error('Article not found', 404);
        }
        $article = $this->articleService->update($article, $request->validated());
        return $this->success($article, 'Article updated');
    }

    public function destroy(string $uuid)
    {
        $article = $this->articleService->findByUuid($uuid);

        if (!$article) {
            return $this->error('Article not found', 404);
        }

        $this->articleService->delete($article);
        return $this->success(null, 'Article deleted');
    }
}

