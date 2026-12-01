SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS vulnlab
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE vulnlab;

DROP TABLE IF EXISTS files;
DROP TABLE IF EXISTS comments;
DROP TABLE IF EXISTS login_history;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS audit_log;
DROP TABLE IF EXISTS password_resets;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS notifications;
DROP TABLE IF EXISTS api_keys;

CREATE TABLE users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    username   VARCHAR(50)  NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,
    email      VARCHAR(100),
    role       ENUM('user','admin') DEFAULT 'user',
    bio        TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE comments (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT,
    content    TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    KEY idx_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE files (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    user_id       INT,
    filename      VARCHAR(255),
    original_name VARCHAR(255),
    uploaded_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE login_history (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    username   VARCHAR(100),
    ip         VARCHAR(45),
    success    TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    KEY idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE audit_log (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT,
    action     VARCHAR(50),
    entity     VARCHAR(50),
    entity_id  INT,
    ip         VARCHAR(45),
    details    TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    KEY idx_user (user_id),
    KEY idx_action (action)
);

CREATE TABLE password_resets (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT NOT NULL,
    token      VARCHAR(64) NOT NULL,
    used       TINYINT(1) DEFAULT 0,
    expires_at DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE products (
    id    INT AUTO_INCREMENT PRIMARY KEY,
    name  VARCHAR(100),
    price DECIMAL(10,2),
    stock INT
);

CREATE TABLE notifications (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT,
    content    TEXT,
    is_read    TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE api_keys (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT NOT NULL,
    key_value  VARCHAR(64) NOT NULL UNIQUE,
    scope      VARCHAR(50) DEFAULT 'read',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO api_keys (user_id, key_value, scope) VALUES
(1, 'sk_admin_0123456789abcdef', 'admin'),
(2, 'sk_user_aaaabbbbccccdddd',  'read');

INSERT INTO products (name, price, stock) VALUES
('Ноутбук', 50000.00, 10),
('Мышь',    1500.00, 100),
('Коврик',   500.00, 50);

INSERT INTO users (username, password, email, role, bio) VALUES
('admin', 'admin123', 'admin@lab.local', 'admin', 'Site administrator'),
('alice', 'alice123', 'alice@lab.local', 'user',  'Hi, I am Alice'),
('bob',   'bob123',   'bob@lab.local',   'user',  'Bob is here');

INSERT INTO users (username, password, email, role, bio) VALUES
('carol', 'qwerty123', 'carol@lab.local', 'user', 'Carol — из утёкшей базы'),
('dave',  'password',  'dave@lab.local',  'user', 'Dave — из утёкшей базы'),
('eve',   'letmein',   'eve@lab.local',   'user', 'Eve — из утёкшей базы'),
('frank', '12345678',  'frank@lab.local', 'user', 'Frank — из утёкшей базы'),
('grace', 'admin',     'grace@lab.local', 'user', 'Grace — из утёкшей базы'),
('heidi', 'qwerty',    'heidi@lab.local', 'user', 'Heidi — из утёкшей базы'),
('ivan',  '1q2w3e4r',  'ivan@lab.local',  'user', 'Ivan — из утёкшей базы');

INSERT INTO comments (user_id, content) VALUES
(1, 'Добро пожаловать в VulnLab!'),
(2, 'Привет, я Alice.'),
(3, 'Bob на связи.');