<?php

namespace Tests\Unit;

use App\Models\Article;
use App\Services\ArticleService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticleServiceTest extends TestCase
{
    use RefreshDatabase;

    protected ArticleService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = $this->app->make(ArticleService::class);
    }

    public function test_can_create_article()
    {
        $data = [
            'uuid' => '123e4567-e89b-12d3-a456-426614174000',
            'title' => 'Test Article',
            'body' => 'This is a test.',
            'status' => 'draft',
        ];

        $article = $this->service->create($data);

        $this->assertInstanceOf(Article::class, $article);
        $this->assertEquals('Test Article', $article->title);
        $this->assertEquals('draft', $article->status);
    }

    public function test_can_update_article()
    {
        $article = Article::factory()->create();

        $updated = $this->service->update($article, [
            'title' => 'Updated Title',
            'body' => $article->body,
            'status' => 'published',
        ]);

        $this->assertEquals('Updated Title', $updated->title);
        $this->assertEquals('published', $updated->status);
    }

    public function test_can_delete_article()
    {
        $article = Article::factory()->create();

        $this->service->delete($article);

        $this->assertDatabaseMissing('articles', [
            'id' => $article->id,
        ]);
    }

    public function test_can_find_by_uuid()
    {
        $article = Article::factory()->create();

        $found = $this->service->findByUuid($article->uuid);

        $this->assertEquals($article->id, $found->id);
    }
}
