-- Import via phpMyAdmin or: mysql -u root < sql/schema.sql

CREATE DATABASE IF NOT EXISTS bluinq CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bluinq;

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(64) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default login: admin / admin123 (change for production)
INSERT INTO users (username, password_hash)
SELECT 'admin', '$2y$10$6kX8O2KaOSp.Me18H6rda.8aOlKmndYodfF8Szkm1JeLjduSvF6aW'
WHERE NOT EXISTS (SELECT 1 FROM users WHERE username = 'admin' LIMIT 1);
