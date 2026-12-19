
DROP DATABASE IF EXISTS contact_manager;
CREATE DATABASE contact_manager
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE contact_manager;

CREATE TABLE contacts (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100) NOT NULL,
    email      VARCHAR(150) NOT NULL UNIQUE,
    phone      VARCHAR(20) DEFAULT NULL,
    group_name VARCHAR(50) NOT NULL DEFAULT 'Chung',
    notes      TEXT DEFAULT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO contacts (name, email, phone, group_name, notes) VALUES
    ('Nguyễn Văn An',   'an.nv@example.com',   '0912345678', 'Cơ quan', 'Đồng nghiệp dự án Web'),
    ('Trần Thị Bích',   'bich.tt@example.com', '0987654321', 'Gia đình','Chị họ ở Hà Nội'),
    ('Lê Minh Khoa',    'khoa.lm@example.com', '0905112233', 'Bạn bè',  'Bạn học cấp 3'),
    ('Phạm Thu Hà',     'ha.pt@example.com',   '0934556677', 'Chung',   'Liên hệ sự kiện'),
    ('Hoàng Quốc Đạt',  'dat.hq@example.com',  '0978990011', 'Khác',    'Kỹ thuật viên hỗ trợ');