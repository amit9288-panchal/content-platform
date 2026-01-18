<?php

return [
    'host' => env('RABBITMQ_HOST', 'message-broker'),
    'port' => env('RABBITMQ_PORT', 5672),
    'user' => env('RABBITMQ_USER', 'guest'),
    'password' => env('RABBITMQ_PASSWORD', 'guest'),
    'exchange' => env('RABBITMQ_EXCHANGE', 'articles.events'),
    'queue' => env('RABBITMQ_QUEUE', 'article.indexer'),
    'dlx_exchange' => env('RABBITMQ_DL_EXCHANGE', 'articles.events.dlx'),
    'dlq_queue' => env('RABBITMQ_DL_QUEUE', 'article.indexer.dlq'),
];

