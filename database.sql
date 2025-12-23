CREATE DATABASE teacher_db;

USE teacher_db;

CREATE TABLE teachers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE files (
    id INT AUTO_INCREMENT PRIMARY KEY,
    teacher_id INT,
    filename VARCHAR(255),
    upload_time DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id)
);

-- Sample user (username: teacher1, password: 123456)
INSERT INTO teachers (username, password)
VALUES ('teacher1', SHA1('123456'));


CREATE TABLE classes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    teacher_id INT,
    class_name VARCHAR(100),
    class_date DATE,
    class_time TIME,
    virtual_link TEXT
);
