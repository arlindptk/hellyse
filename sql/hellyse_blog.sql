-- Base Hellyse — blog (articles, images, commentaires, likes)
-- À exécuter dans MySQL/MariaDB : mysql -u root -p < sql/hellyse_blog.sql

CREATE DATABASE IF NOT EXISTS hellyse
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE hellyse;

CREATE TABLE posts (
  id              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  title           VARCHAR(255)    NOT NULL,
  slug            VARCHAR(280)    NOT NULL,
  excerpt         TEXT            NULL,
  body            MEDIUMTEXT      NULL,
  is_published    TINYINT(1)      NOT NULL DEFAULT 0,
  published_at    DATETIME(6)     NULL,
  created_at      DATETIME(6)     NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  updated_at      DATETIME(6)     NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),
  UNIQUE KEY uk_posts_slug (slug),
  KEY idx_posts_published (is_published, published_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE post_images (
  id           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  post_id      BIGINT UNSIGNED NOT NULL,
  image_url    VARCHAR(512)    NOT NULL,
  alt_text     VARCHAR(500)    NULL,
  caption      TEXT            NULL,
  sort_order   INT UNSIGNED    NOT NULL DEFAULT 0,
  created_at   DATETIME(6)     NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  CONSTRAINT fk_post_images_post
    FOREIGN KEY (post_id) REFERENCES posts (id)
    ON DELETE CASCADE ON UPDATE CASCADE,
  KEY idx_post_images_post (post_id, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE comments (
  id            BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  post_id       BIGINT UNSIGNED NOT NULL,
  parent_id     BIGINT UNSIGNED NULL,
  author_name   VARCHAR(120)    NOT NULL,
  author_email  VARCHAR(255)    NULL,
  body          TEXT            NOT NULL,
  is_approved   TINYINT(1)      NOT NULL DEFAULT 0,
  created_at    DATETIME(6)     NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  CONSTRAINT fk_comments_post
    FOREIGN KEY (post_id) REFERENCES posts (id)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_comments_parent
    FOREIGN KEY (parent_id) REFERENCES comments (id)
    ON DELETE CASCADE ON UPDATE CASCADE,
  KEY idx_comments_post (post_id, is_approved, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE post_likes (
  id           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  post_id      BIGINT UNSIGNED NOT NULL,
  visitor_key  VARCHAR(64)     NOT NULL,
  created_at   DATETIME(6)     NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  CONSTRAINT fk_post_likes_post
    FOREIGN KEY (post_id) REFERENCES posts (id)
    ON DELETE CASCADE ON UPDATE CASCADE,
  UNIQUE KEY uk_post_likes_visitor (post_id, visitor_key),
  KEY idx_post_likes_post (post_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
