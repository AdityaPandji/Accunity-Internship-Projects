CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100),
    username VARCHAR(50),
    email VARCHAR(100),
    phone VARCHAR(15),
    gender VARCHAR(10),
    dob DATE,
    password VARCHAR(255)
);
