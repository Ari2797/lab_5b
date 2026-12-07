-- Q1 & Q2: run this in phpMyAdmin (SQL tab) or: mysql -u root < lab_5b.sql
CREATE DATABASE IF NOT EXISTS Lab_5b;
USE Lab_5b;

CREATE TABLE IF NOT EXISTS users (
  matric VARCHAR(10) PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role VARCHAR(10) NOT NULL
);
