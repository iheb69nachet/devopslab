-- DevSecOps Lab — Database seed
-- This file is auto-executed by MySQL on first container start

CREATE TABLE IF NOT EXISTS users (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    username      VARCHAR(50)  NOT NULL UNIQUE,
    email         VARCHAR(100) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    password      VARCHAR(50)  NOT NULL,   -- plaintext, intentional for vulnerable demo
    role          ENUM('user','admin') DEFAULT 'user',
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- password123 bcrypt hash (cost 10) for the secure app
INSERT INTO users (username, email, password_hash, password, role) VALUES
('admin', 'admin@lab.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'password123', 'admin'),
('alice', 'alice@lab.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'password123', 'user'),
('bob',   'bob@lab.local',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'password123', 'user');

-- Sensitive data — exists to make UNION-based SQLi dangerous and concrete
CREATE TABLE IF NOT EXISTS credit_cards (
    id      INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    number  VARCHAR(20) NOT NULL,
    expiry  VARCHAR(7)  NOT NULL
);

INSERT INTO credit_cards (user_id, number, expiry) VALUES
(1, '4111111111111111', '12/27'),
(2, '5500005555555555', '06/26'),
(3, '340000000000009',  '03/25');
