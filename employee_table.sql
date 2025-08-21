CREATE TABLE employee (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    position VARCHAR(100) NOT NULL,
    salary DECIMAL(10,2) NOT NULL
);

INSERT INTO employee (name, position, salary)
VALUES
('John Doe', 'Manager', 55000.00),
('Jane Smith', 'Developer', 45000.00),
('Mike Johnson', 'Designer', 40000.00);
