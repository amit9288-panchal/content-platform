ALTER USER 'app'@'%'
IDENTIFIED WITH mysql_native_password
BY 'secret';

-- Create databases
CREATE DATABASE IF NOT EXISTS articles_service;
CREATE DATABASE IF NOT EXISTS article_indexer_service;

-- Create test database for testing
CREATE DATABASE IF NOT EXISTS articles_service_test;

-- Grant privileges
GRANT ALL PRIVILEGES ON articles_service.* TO 'app'@'%';
GRANT ALL PRIVILEGES ON article_indexer_service.* TO 'app'@'%';
GRANT ALL PRIVILEGES ON articles_service_test.* TO 'app'@'%';

FLUSH PRIVILEGES;
