CREATE DATABASE anentimos;
USE anentimos;

CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 username VARCHAR(50),
 password VARCHAR(255),
 role ENUM('admin','officer','member') DEFAULT 'member'
);

CREATE TABLE players (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(50),
 class VARCHAR(50),
 role VARCHAR(50)
);

CREATE TABLE wars (
 id INT AUTO_INCREMENT PRIMARY KEY,
 war_date DATE,
 type VARCHAR(50),
 note TEXT
);
