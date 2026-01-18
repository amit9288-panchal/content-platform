<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;
use App\Models\IndexedArticle;

class ConsumeArticles extends Command
{
    protected $signature = 'articles:consume-events';
    protected $description = 'Consume article events from RabbitMQ with DLQ support';

    public function handle()
    {
        $host = config('rabbitmq.host');
        $port = config('rabbitmq.port');
        $user = config('rabbitmq.user');
        $pass = config('rabbitmq.password');
        $exchange = config('rabbitmq.exchange');
        $queue = config('rabbitmq.queue');
        $dlxExchange = config('rabbitmq.dlx_exchange');
        $dlqQueue = config('rabbitmq.dlq_queue');

        $connection = new AMQPStreamConnection(
            $host,
            $port,
            $user,
            $pass,
            '/',
            false,
            'AMQPLAIN',
            null,
            'en_US',
            10.0,
            20.0,
            null,
            false,
            10
        );

        $channel = $connection->channel();

        $channel->exchange_declare($dlxExchange, 'fanout', false, true, false);
        $channel->queue_declare($dlqQueue, false, true, false, false);
        $channel->queue_bind($dlqQueue, $dlxExchange);

        $channel->queue_declare(
            $queue,
            false,
            true,
            false,
            false,
            false,
            [
                'x-dead-letter-exchange' => ['S', $dlxExchange],
                'x-dead-letter-routing-key' => ['S', $dlqQueue],
            ]
        );

        $channel->exchange_declare($exchange, 'topic', false, true, false);
        $channel->queue_bind($queue, $exchange, 'article.#');


        $this->info("Waiting for article events on queue [$queue]...");

        $callback = function (AMQPMessage $msg) {
            $payload = json_decode($msg->body, true);
            $event = $msg->getRoutingKey();
            $uuid = $payload['uuid'] ?? null;
            try {
                if (!$uuid) {
                    $msg->ack();
                    return;
                }
                match ($event) {
                    'article.created', 'article.updated' => IndexedArticle::updateOrCreate(
                        ['article_id' => $uuid],
                        [
                            'title' => $payload['title'] ?? null,
                            'body' => $payload['body'] ?? null,
                            'status' => $payload['status'] ?? null,
                            'last_event' => $event,
                            'last_event_at' => now(),
                        ]
                    ),
                    'article.deleted' => IndexedArticle::updateOrCreate(
                        ['article_id' => $uuid],
                        [
                            'status' => 'deleted',
                            'last_event' => $event,
                            'last_event_at' => now(),
                        ]
                    ),
                    default => null,
                };

                $msg->ack();
            } catch (\Throwable $e) {
                $msg->nack(false, false);
            }
        };

        $channel->basic_consume(
            $queue,
            '',
            false,
            false,
            false,
            false,
            $callback
        );

        while (count($channel->callbacks)) {
            $channel->wait();
        }

        $channel->close();
        $connection->close();
    }
}
