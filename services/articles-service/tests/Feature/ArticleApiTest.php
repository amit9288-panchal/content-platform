<?php

namespace Tests\Feature;

use App\Models\Article;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticleApiTest extends TestCase
{
    use RefreshDatabase;

    protected string $apiToken;

    protected function setUp(): void
    {
        parent::setUp();
        $this->apiToken = config('app.api_auth_token');
    }

    /**
     * Helper to include Authorization headers
     */
    protected function headers(array $extra = []): array
    {
        return array_merge([
            'Authorization' => 'Bearer ' . $this->apiToken,
            'Accept' => 'application/json',
        ], $extra);
    }

    public function test_api_requires_authentication()
    {
        $response = $this->getJson('/api/v1/articles');

        $response->assertStatus(401)
            ->assertJson([
                'success' => false,
                'message' => 'Unauthorized',
            ]);
    }

    public function test_api_allows_authenticated_requests()
    {
        $response = $this->getJson('/api/v1/articles', $this->headers());

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'data' => [],
            ]);
    }

    public function test_cannot_create_article_without_required_fields()
    {
        $response = $this->postJson('/api/v1/articles', [], $this->headers());

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title', 'body']);
    }

    public function test_can_create_article_successfully()
    {
        $payload = [
            'title' => 'Test Article',
            'body' => 'This is a test.',
            'status' => 'draft',
        ];

        $response = $this->postJson('/api/v1/articles', $payload, $this->headers());

        $response->assertStatus(201)
            ->assertJson([
                'status' => 'success',
                'message' => 'Article created',
                'data' => [
                    'title' => 'Test Article',
                    'body' => 'This is a test.',
                    'status' => 'draft',
                ],
            ]);

        $this->assertDatabaseHas('articles', [
            'title' => 'Test Article',
            'body' => 'This is a test.',
            'status' => 'draft',
        ]);
    }

    public function test_can_update_article()
    {
        $article = Article::factory()->create([
            'title' => 'Old Title',
            'body' => 'Old body',
            'status' => 'draft',
        ]);

        $payload = [
            'title' => 'Updated Title',
            'body' => 'Updated body',
            'status' => 'published',
        ];

        $response = $this->putJson("/api/v1/articles/{$article->uuid}", $payload, $this->headers());

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'message' => 'Article updated',
                'data' => [
                    'title' => 'Updated Title',
                    'body' => 'Updated body',
                    'status' => 'published',
                ],
            ]);

        $this->assertDatabaseHas('articles', [
            'uuid' => $article->uuid,
            'title' => 'Updated Title',
            'body' => 'Updated body',
            'status' => 'published',
        ]);
    }

    public function test_can_delete_article()
    {
        $article = Article::factory()->create();

        $response = $this->deleteJson("/api/v1/articles/{$article->uuid}", [], $this->headers());

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'message' => 'Article deleted',
            ]);

        $this->assertDatabaseMissing('articles', [
            'uuid' => $article->uuid,
        ]);
    }

    public function test_can_list_articles()
    {
        Article::factory()->count(3)->create();

        $response = $this->getJson('/api/v1/articles', $this->headers());

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
            ])
            ->assertJsonCount(3, 'data');
    }

    public function test_can_show_single_article()
    {
        $article = Article::factory()->create();

        $response = $this->getJson("/api/v1/articles/{$article->uuid}", $this->headers());

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'data' => [
                    'uuid' => $article->uuid,
                    'title' => $article->title,
                    'body' => $article->body,
                    'status' => $article->status,
                ],
            ]);
    }

    public function test_cannot_create_article_with_invalid_status()
    {
        $payload = [
            'title' => 'Invalid Article',
            'body' => 'Testing invalid status',
            'status' => 'invalid_status',
        ];

        $response = $this->postJson('/api/v1/articles', $payload, $this->headers());

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['status']);
    }
}
