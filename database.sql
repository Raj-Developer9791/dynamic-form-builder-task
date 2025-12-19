
CREATE DATABASE dynamic_forms;
USE dynamic_forms;

CREATE TABLE forms (
 id INT AUTO_INCREMENT PRIMARY KEY,
 form_name VARCHAR(255)
);

CREATE TABLE form_fields (
 id INT AUTO_INCREMENT PRIMARY KEY,
 form_id INT,
 label VARCHAR(255),
 type VARCHAR(50),
 required TINYINT(1)
);

CREATE TABLE form_responses (
 id INT AUTO_INCREMENT PRIMARY KEY,
 form_id INT,
 user_name VARCHAR(255),
 submitted_at DATETIME
);

CREATE TABLE form_response_values (
 id INT AUTO_INCREMENT PRIMARY KEY,
 response_id INT,
 field_id INT,
 value TEXT
);
