-- Création de la base et des tables
CREATE DATABASE IF NOT EXISTS bandnames;
USE bandnames;


CREATE TABLE IF NOT EXISTS adjectives (
id INT AUTO_INCREMENT PRIMARY KEY,
word VARCHAR(100) NOT NULL
);


CREATE TABLE IF NOT EXISTS nouns (
id INT AUTO_INCREMENT PRIMARY KEY,
word VARCHAR(100) NOT NULL
);


-- Peupler (au minimum 10 éléments chacun)
INSERT INTO adjectives (word) VALUES
('Last'), ('Midnight'), ('Silent'), ('Wild'), ('Golden'),
('Broken'), ('Electric'), ('Dusty'), ('Lonely'), ('Hidden')
ON DUPLICATE KEY UPDATE word=word;


INSERT INTO nouns (word) VALUES
('Llamas'), ('Biscuits'), ('Sailors'), ('Dreamers'), ('Roses'),
('Wolves'), ('Riders'), ('Ghosts'), ('Stars'), ('Machines')
ON DUPLICATE KEY UPDATE word=word;