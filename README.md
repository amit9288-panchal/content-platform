# Content Platform

A modular content management platform built with **PHP (Laravel)**, **RabbitMQ**, and **MySQL**, designed to handle articles and real-time indexing events. The project is fully containerized with **Docker**, supporting both development and production environments.

---

## Table of Contents

1. [Project Structure](#project-structure)
2. [Services](#services)
3. [Development Setup](#development-setup)
4. [Production Setup](#production-setup)
5. [Docker Details](#docker-details)
6. [RabbitMQ Configuration](#rabbitmq-configuration)
7. [MySQL Configuration](#mysql-configuration)
8. [Troubleshooting](#troubleshooting)
9. [API](#api)
10. [Screenshots](#screenshots)

---

## Project Structure

```text
content-platform/
├── docker-compose.dev.yml
├── docker-compose.prod.yml
├── README.md
├── infrastructure/
│   ├── mysql/
│   │   └── init/
│   │       └── create-databases.sql
│   └── rabbitmq/
│       └── definitions.json
├── services/
│   ├── articles-service/
│   │   ├── docker/
│   │   │   ├── dev/
│   │   │   │   └── Dockerfile
│   │   │   └── prod/
│   │   │       ├── Dockerfile
│   │   │       └── nginx.conf
│   │   └── .env
│   └── article-indexer-service/
│       ├── docker/
│       │   ├── dev/
│       │   │   └── Dockerfile
│       │   └── prod/
│       │       ├── Dockerfile
│       │       └── nginx.conf
│       └── .env
```
---

## Services
The platform consists of two main services:

**1. Articles Service**
```
    • Handles CRUD operations for articles.
    • Exposes API endpoints.
    • Runs Laravel application with PHP-FPM.
```
**2. Article Indexer Service**
```
   • Listens to RabbitMQ events from **articles.events** exchange.
   • Updates search indexes or performs background processing.
```
**Other services:**
```
   • RabbitMQ: Handles event messaging between services.
   • MySQL: Stores service data and testing databases.
   • Nginx (Prod): Serves articles-service in production.
```
____

## Development Setup
**1. Start dev environment**
```
docker-compose -f docker-compose.dev.yml up -d
```
**2. Check running container**
```
docker ps
```
**3. Connect to Article Service(Set environment file, install dependencies, run migration)**
```
docker exec -it articles-service sh
cp .env.example .env
composer install
php artisan migrate
```
____

## Production Setup
**1. build production image and start server(Set environment file, install dependencies, run migration)**
```
docker-compose -f docker-compose.prod.yml build
docker-compose -f docker-compose.prod.yml up -d

cp .env.example .env
composer install
php artisan migrate

```
**2. Access Services**
```
    • Article Service: http://localhost (Nginx)
    • RabbitMQ: http://localhost:15672
```
**Note :** Prod Image required copying all files before running composer

____

## Docker Details
**Networks:** content-network (bridge)
**Volumes:**
    mysql-data → MySql persistence
    articles-service-vendor → Composer dependencies
    article-indexer-service-vendor → Composer dependencies

____
## RabbitMQ Configuration
Defined in **infrastructure/rabbitmq/definitions.json**
    **Vhost:** /
    **User:** guest
    **Exchanges:** articles.events (topic)
    **Queue:**
            article.indexer
            article.indexer.dlq (dead-letter queue)
    **Bindings:** Each queue listens to the corresponding routing key

____
## Mysql Configuration
Docker used a file in **infrastructure/mysql/init/create-databases.sql**
    Databases:
          articles_service
          article_indexer_service  
          article_service_test (for testing)  

____
## Troubleshooting
**Logs:**
```
docker logs -f articles-service
docker logs -f article-indexer-service
```
**Consumer command:**
```
docker exec -it article-indexer-service sh
php artisan articles:consume-events
```
____
## API

**Create Article**
```
curl --location 'http://localhost:8000/api/v1/articles' \
--header 'Authorization: Bearer ***********' \
--header 'Content-Type: application/json' \
--data '{
        "title":"first Artical",
        "body":"This is just for testing",
        "status":"published"
        }'
```

**Show Article**
```
curl --location 'http://localhost:8000/api/v1/articles/2566ed4a-70c8-461f-9106-498c71348277' \
--header 'Authorization: Bearer *********** '
```

**Update Article**
```
curl --location --request PUT 'http://localhost:8000/api/v1/articles/2566ed4a-70c8-461f-9106-498c71348277' \
--header 'Authorization: Bearer **************' \
--header 'Content-Type: application/json' \
--data '{
        "title":"First Artical Update",
        "body":"This is just for testing"
    }'
```

**Delete Article**
```
curl --location --request DELETE 'http://localhost:8000/api/v1/articles/2566ed4a-70c8-461f-9106-498c71348277' \
--header 'Authorization: Bearer ******'
```
**Get All Articles**
```
curl --location 'http://localhost:8000/api/v1/articles' \
--header 'Authorization: Bearer ******'
```

____
## Screenshots
<img width="1088" height="753" alt="image" src="https://github.com/user-attachments/assets/47e2da51-b84c-4c99-99ab-ac3faf5a1c4a" />

<img width="1203" height="310" alt="image" src="https://github.com/user-attachments/assets/3ee1343b-5f4f-44e1-af74-c40bc861e04c" />

<img width="1507" height="521" alt="image" src="https://github.com/user-attachments/assets/e52c1650-a838-4b22-b8cf-e3850e5587d9" />

<img width="1510" height="490" alt="image" src="https://github.com/user-attachments/assets/a403f786-1b85-458b-beb1-b9928ae43027" />

