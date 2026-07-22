CREATE DATABASE hyderabad_tour;
USE hyderabad_tour;
CREATE TABLE registration(
id INT AUTO_INCREMENT PRIMARY KEY,
first_name VARCHAR(50),
last_name VARCHAR(50),
gender VARCHAR(10),
age_group VARCHAR(20),
email_id VARCHAR(100),
days_selected INT,
amount INT
);