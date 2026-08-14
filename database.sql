-- Create the database
CREATE DATABASE IF NOT EXISTS php_exercises;

-- Use the database
USE php_exercises;

-- Create the users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    message TEXT
);

-- Insert a sample record
INSERT INTO users (name, email, message)
VALUES (
    'John Doe',
    'john@example.com',
    'Hello there!'
);