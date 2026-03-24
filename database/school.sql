--CREATE DATABASE school_pro;
--USE school_pro;

CREATE TABLE users(
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100),
email VARCHAR(100),
password VARCHAR(255),
role ENUM('admin','teacher','student')
);

CREATE TABLE students(
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100),
email VARCHAR(100),
class VARCHAR(50)
);

CREATE TABLE teachers(
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100),
email VARCHAR(100),
subject VARCHAR(100)
);

CREATE TABLE courses(
id INT AUTO_INCREMENT PRIMARY KEY,
title VARCHAR(100),
teacher_id INT
);

CREATE TABLE attendance(
id INT AUTO_INCREMENT PRIMARY KEY,
student_id INT,
date DATE,
status VARCHAR(10)
);

CREATE TABLE grades(
id INT AUTO_INCREMENT PRIMARY KEY,
student_id INT,
course_id INT,
grade VARCHAR(5)
);