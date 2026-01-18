<?php

namespace App\Services;

use App\Models\Article;
use Throwable;


class ArticleService
{
    protected MessageService $messageService;

    public function __construct(MessageService $messageService)
    {
        $this->messageService = $messageService;
    }

    public function list($perPage = 10)
    {
        return Article::paginate($perPage);
    }

    public function findByUuid(string $uuid): ?Article
    {
        return Article::where('uuid', $uuid)->first();
    }

    public function create(array $data): Article
    {
        $article = Article::create($data);

        $this->messageService->publish(
            'article.created',
            $article->toArray()
        );

        return $article;
    }


    public function update(Article $article, array $data): Article
    {
        try {
            $article->update($data);
            $this->messageService->publish('article.updated', $article->toArray());

            return $article;
        } catch (Throwable $e) {
            logger()->error('Article creation failed', [
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    public function delete(Article $article): bool
    {
        $uuid = $article->uuid;
        $deleted = $article->delete();

        if ($deleted) {
            $this->messageService->publish('article.deleted', ['uuid' => $uuid]);
        }

        return $deleted;
    }
}
