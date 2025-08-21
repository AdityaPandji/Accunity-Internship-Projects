CREATE TABLE customer (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(15)
);

INSERT INTO customer (name, email, phone)
VALUES
('Alice Brown', 'alice@example.com', '9876543210'),
('Bob White', 'bob@example.com', '8765432109'),
('Charlie Green', 'charlie@example.com', '7654321098');
