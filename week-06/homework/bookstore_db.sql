-- ============================================================================
-- Author      : Le Thi Khanh Linh
-- Student ID  : 23070477
-- Assignment  : Online Bookstore Relational Database (3NF) - INS3064
-- Date        : 2026-12-19
-- ============================================================================
-- Normalization Explanation (3NF):
--   1NF: Every column stores atomic values; multi-valued attributes (authors,
--        categories, order lines) are separated into junction/child tables.
--   2NF: Surrogate auto-increment PKs and composite keys prevent partial
--        dependencies; order_items.unit_price snapshots price at order time.
--   3NF: Transitive dependencies are removed. Author, publisher, and customer
--        details stay in their own tables; orders.shipping_address stores the
--        actual delivery destination of that order.
-- ============================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP DATABASE IF EXISTS bookstore_db;
CREATE DATABASE bookstore_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE bookstore_db;

DROP TABLE IF EXISTS reviews;
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS book_categories;
DROP TABLE IF EXISTS book_authors;
DROP TABLE IF EXISTS books;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS publishers;
DROP TABLE IF EXISTS authors;
DROP TABLE IF EXISTS customers;

-- 1. Authors
CREATE TABLE authors (
    author_id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name   VARCHAR(120) NOT NULL,
    bio         TEXT NULL,
    nationality VARCHAR(60) NULL,
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Book authors';

-- 2. Publishers
CREATE TABLE publishers (
    publisher_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name         VARCHAR(120) NOT NULL UNIQUE,
    address      VARCHAR(255) NULL,
    website      VARCHAR(200) NULL,
    created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Book publishers';

-- 3. Categories (self-referencing for subcategories)
CREATE TABLE categories (
    category_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL UNIQUE,
    description TEXT NULL,
    parent_id   INT UNSIGNED NULL,
    CONSTRAINT fk_categories_parent
        FOREIGN KEY (parent_id) REFERENCES categories (category_id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Hierarchical book categories';

-- 4. Books
CREATE TABLE books (
    book_id        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title          VARCHAR(200) NOT NULL,
    isbn           VARCHAR(20) NOT NULL UNIQUE,
    price          DECIMAL(10, 2) NOT NULL,
    stock_qty      INT UNSIGNED NOT NULL DEFAULT 0,
    published_date DATE NULL,
    publisher_id   INT UNSIGNED NOT NULL,
    created_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_books_price CHECK (price > 0),
    CONSTRAINT fk_books_publisher
        FOREIGN KEY (publisher_id) REFERENCES publishers (publisher_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Book catalog';

-- 5. Book <-> Authors (M:N)
CREATE TABLE book_authors (
    book_id      INT UNSIGNED NOT NULL,
    author_id    INT UNSIGNED NOT NULL,
    author_order TINYINT UNSIGNED NOT NULL DEFAULT 1,
    PRIMARY KEY (book_id, author_id),
    CONSTRAINT fk_ba_book
        FOREIGN KEY (book_id) REFERENCES books (book_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_ba_author
        FOREIGN KEY (author_id) REFERENCES authors (author_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Join table for books and authors';

-- 6. Book <-> Categories (M:N)
CREATE TABLE book_categories (
    book_id     INT UNSIGNED NOT NULL,
    category_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (book_id, category_id),
    CONSTRAINT fk_bc_book
        FOREIGN KEY (book_id) REFERENCES books (book_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_bc_category
        FOREIGN KEY (category_id) REFERENCES categories (category_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Join table for books and categories';

-- 7. Customers
CREATE TABLE customers (
    customer_id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name     VARCHAR(120) NOT NULL,
    email         VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    address       VARCHAR(255) NOT NULL,
    created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Registered customers';

-- 8. Orders
CREATE TABLE orders (
    order_id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_id      INT UNSIGNED NOT NULL,
    order_date       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status           ENUM('Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled') NOT NULL DEFAULT 'Pending',
    total_amount     DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    shipping_address VARCHAR(255) NOT NULL,
    CONSTRAINT chk_orders_total CHECK (total_amount >= 0),
    CONSTRAINT fk_orders_customer
        FOREIGN KEY (customer_id) REFERENCES customers (customer_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Customer orders';

-- 9. Order Items
CREATE TABLE order_items (
    order_item_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id      INT UNSIGNED NOT NULL,
    book_id       INT UNSIGNED NOT NULL,
    quantity      INT UNSIGNED NOT NULL,
    unit_price    DECIMAL(10, 2) NOT NULL,
    subtotal      DECIMAL(10, 2) NOT NULL,
    CONSTRAINT chk_oi_qty      CHECK (quantity > 0),
    CONSTRAINT chk_oi_price    CHECK (unit_price > 0),
    CONSTRAINT chk_oi_subtotal CHECK (subtotal >= 0),
    CONSTRAINT fk_oi_order
        FOREIGN KEY (order_id) REFERENCES orders (order_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_oi_book
        FOREIGN KEY (book_id) REFERENCES books (book_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,
    UNIQUE KEY uq_order_book (order_id, book_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Line items in each order';

-- 10. Reviews
CREATE TABLE reviews (
    review_id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    book_id     INT UNSIGNED NOT NULL,
    customer_id INT UNSIGNED NOT NULL,
    rating      TINYINT UNSIGNED NOT NULL,
    comment     TEXT NULL,
    review_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_reviews_rating CHECK (rating BETWEEN 1 AND 5),
    CONSTRAINT fk_reviews_book
        FOREIGN KEY (book_id) REFERENCES books (book_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_reviews_customer
        FOREIGN KEY (customer_id) REFERENCES customers (customer_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    UNIQUE KEY uq_book_customer_review (book_id, customer_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Customer book reviews';

SET FOREIGN_KEY_CHECKS = 1;

-- Sample Data
INSERT INTO authors (full_name, bio, nationality) VALUES
    ('Nguyen Nhat Anh', 'Vietnamese author known for youth fiction.', 'Vietnam'),
    ('Robert C. Martin', 'Software engineer and author of Clean Code.', 'USA'),
    ('Martin Kleppmann', 'Distributed systems researcher and author.', 'UK'),
    ('Tran Minh Duc', 'Writer specializing in applied data systems.', 'Vietnam'),
    ('Haruki Murakami', 'Novelist and essayist.', 'Japan'),
    ('Yuval Noah Harari', 'Historian and author.', 'Israel');

INSERT INTO publishers (name, address, website) VALUES
    ('NXB Tre', '161B Ly Chinh Thang, District 3, HCMC', '[https://nxbtre.com.vn](https://nxbtre.com.vn)'),
    ('OReilly Media', '1005 Gravenstein Hwy N, Sebastopol, CA', '[https://oreilly.com](https://oreilly.com)'),
    ('NXB Kim Dong', '55 Quang Trung, Hai Ba Trung, Hanoi', '[https://nxbkimdong.com.vn](https://nxbkimdong.com.vn)'),
    ('Penguin Random House', '1745 Broadway, New York, NY', '[https://penguinrandomhouse.com](https://penguinrandomhouse.com)');

INSERT INTO categories (name, description, parent_id) VALUES
    ('Technology', 'Computing, engineering, and software books', NULL),
    ('Literature', 'Novels, essays, and storytelling', NULL),
    ('Databases', 'Relational and distributed storage systems', 1),
    ('Web Development', 'Frontend, backend, and HTTP architecture', 1),
    ('History', 'World and regional history', NULL),
    ('Vietnamese Fiction', 'Contemporary and classic Vietnamese works', 2);

INSERT INTO books (title, isbn, price, stock_qty, published_date, publisher_id) VALUES
    ('Mat Biec', '9786041000011', 120000.00, 45, '2019-12-01', 1),
    ('Clean Code', '9780132350884', 650000.00, 30, '2008-08-01', 2),
    ('Designing Data-Intensive Applications', '9781449373320', 890000.00, 20, '2017-03-16', 2),
    ('SQL for Modern Analytics', '9786041000042', 310000.00, 18, '2023-05-10', 1),
    ('Kafka on the Shore', '9781400079278', 240000.00, 25, '2005-01-25', 4),
    ('Sapiens', '9780062316097', 350000.00, 40, '2014-02-10', 4),
    ('Cho Toi Xin Mot Ve Di Tuoi Tho', '9786042000077', 95000.00, 60, '2018-09-01', 3),
    ('Distributed Systems Handbook', '9786041000084', 520000.00, 15, '2024-02-20', 2);

INSERT INTO book_authors (book_id, author_id, author_order) VALUES
    (1, 1, 1),
    (2, 2, 1),
    (3, 3, 1),
    (4, 4, 1),
    (4, 3, 2),
    (5, 5, 1),
    (6, 6, 1),
    (7, 1, 1),
    (8, 3, 1),
    (8, 4, 2);

INSERT INTO book_categories (book_id, category_id) VALUES
    (1, 2), (1, 6),
    (2, 1), (2, 4),
    (3, 1), (3, 3),
    (4, 1), (4, 3),
    (5, 2),
    (6, 5),
    (7, 2), (7, 6),
    (8, 1), (8, 3);

INSERT INTO customers (full_name, email, password_hash, address) VALUES
    ('Le Thi Khanh Linh', 'linh.ltk@example.com', '$2y$10$examplehash1111111111111111111111111111111111111', 'Tay Mo, Nam Tu Liem, Hanoi'),
    ('Nguyen Ngoc Hai Nam', 'nam.nnh@example.com', '$2y$10$examplehash2222222222222222222222222222222222222', 'Cau Giay, Hanoi'),
    ('Tran Quynh Anh', 'anh.tq@example.com', '$2y$10$examplehash3333333333333333333333333333333333333', 'Dong Da, Hanoi'),
    ('Pham Minh Duc', 'duc.pm@example.com', '$2y$10$examplehash4444444444444444444444444444444444444', 'Hai Chau, Da Nang'),
    ('Hoang Thao Vy', 'vy.ht@example.com', '$2y$10$examplehash5555555555555555555555555555555555555', 'District 1, HCMC');

INSERT INTO orders (customer_id, order_date, status, total_amount, shipping_address) VALUES
    (1, '2026-11-02 10:15:00', 'Delivered',  770000.00, 'Tay Mo, Nam Tu Liem, Hanoi'),
    (1, '2026-12-05 14:30:00', 'Processing', 890000.00, 'Tay Mo, Nam Tu Liem, Hanoi'),
    (2, '2026-11-12 09:00:00', 'Shipped',    960000.00, 'Cau Giay, Hanoi'),
    (3, '2026-11-20 19:45:00', 'Delivered',  590000.00, 'Dong Da, Hanoi'),
    (4, '2026-12-01 16:10:00', 'Pending',    520000.00, 'Hai Chau, Da Nang'),
    (5, '2026-12-10 11:20:00', 'Delivered',  445000.00, 'District 1, HCMC');

INSERT INTO order_items (order_id, book_id, quantity, unit_price, subtotal) VALUES
    (1, 1, 1, 120000.00, 120000.00),
    (1, 2, 1, 650000.00, 650000.00),
    (2, 3, 1, 890000.00, 890000.00),
    (3, 2, 1, 650000.00, 650000.00),
    (3, 4, 1, 310000.00, 310000.00),
    (4, 5, 1, 240000.00, 240000.00),
    (4, 6, 1, 350000.00, 350000.00),
    (5, 8, 1, 520000.00, 520000.00),
    (6, 6, 1, 350000.00, 350000.00),
    (6, 7, 1,  95000.00,  95000.00),
    (3, 7, 2,  95000.00, 190000.00),
    (4, 1, 1, 120000.00, 120000.00),
    (6, 1, 1, 120000.00, 120000.00);

INSERT INTO reviews (book_id, customer_id, rating, comment) VALUES
    (1, 1, 5, 'Nostalgic and easy to read.'),
    (2, 1, 5, 'Essential refactoring guide.'),
    (3, 1, 5, 'Deep coverage of data systems.'),
    (2, 2, 4, 'Great examples, slightly dated in parts.'),
    (4, 2, 5, 'Practical queries for analytics.'),
    (5, 3, 4, 'Atmospheric storytelling.'),
    (6, 3, 5, 'Broad historical perspective.'),
    (7, 5, 5, 'Warm and memorable.'),
    (6, 5, 4, 'Clear structure.'),
    (8, 4, 4, 'Solid overview of distributed systems.');
