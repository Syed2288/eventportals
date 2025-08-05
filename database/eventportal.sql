CREATE DATABASE IF NOT EXISTS eventportal;
USE eventportal;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(255) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS events (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  event_date DATE NOT NULL,
  location VARCHAR(255) NOT NULL,
  description TEXT
);

INSERT INTO events (title, event_date, location, description) VALUES
('React Conference 2025', '2025-10-07', 'Online', 'Learn all about React!'),
('Web Dev Bootcamp', '2025-09-20', 'New York', 'Intensive web development training.'),
('JavaScript Summit', '2025-11-12', 'San Francisco', 'JS conference for all levels.');
