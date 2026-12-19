CREATE DATABASE IF NOT EXISTS product_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE product_management;

DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS categories;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    category_id INT NULL,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_products_category FOREIGN KEY (category_id)
        REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO categories (name, description) VALUES
('Điện thoại', 'Điện thoại thông minh và phụ kiện'),
('Laptop', 'Máy tính xách tay'),
('Phụ kiện', 'Phụ kiện công nghệ');

INSERT INTO products (name, description, price, category_id) VALUES
('Smartphone Alpha', 'Điện thoại thông minh màn hình OLED.', 12990000, 1),
('Laptop Nova 14', 'Laptop mỏng nhẹ phục vụ học tập và công việc.', 18990000, 2),
('Tai nghe AirSound', 'Tai nghe không dây, pin lâu.', 1590000, 3),
('Smartphone Beta', 'Camera độ phân giải cao, pin dung lượng lớn.', 8990000, 1),
('Laptop Pro 15', 'Laptop hiệu năng cao.', 25990000, 2),
('Chuột không dây', 'Chuột không dây kết nối Bluetooth.', 350000, 3),
('Bàn phím cơ', 'Bàn phím cơ gọn nhẹ.', 1290000, 3),
('Smartphone Mini', 'Thiết kế nhỏ gọn.', 6990000, 1),
('Laptop Study', 'Laptop cho sinh viên.', 13990000, 2),
('Sạc nhanh USB-C', 'Bộ sạc nhanh công suất cao.', 490000, 3),
('Ốp lưng điện thoại', 'Ốp lưng chống sốc.', 150000, 3);


DROP TABLE IF EXISTS users;
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
