CREATE DATABASE cloudvault;
USE cloudvault;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    role ENUM('admin','user') DEFAULT 'user',
    storage_limit INT DEFAULT 100,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE folders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    folder_name VARCHAR(150),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE files (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    folder_id INT,
    filename VARCHAR(255),
    filetype VARCHAR(50),
    filesize INT,
    filepath VARCHAR(255),
    downloads INT DEFAULT 0,
    is_shared TINYINT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE file_shares (
    id INT AUTO_INCREMENT PRIMARY KEY,
    file_id INT,
    shared_with VARCHAR(100),
    permission ENUM('view','download'),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);