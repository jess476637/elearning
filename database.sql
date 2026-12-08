-- Base de données du projet e-learning
CREATE DATABASE IF NOT EXISTS elearning CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE elearning;

-- Utilisateur MySQL dédié à l'application (change le mot de passe si tu veux)
CREATE USER IF NOT EXISTS 'elearning'@'localhost' IDENTIFIED BY 'elearning123';
GRANT ALL PRIVILEGES ON elearning.* TO 'elearning'@'localhost';
FLUSH PRIVILEGES;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  mot_de_passe VARCHAR(255) NOT NULL,
  role ENUM('admin','etudiant') NOT NULL DEFAULT 'etudiant',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS courses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titre VARCHAR(150) NOT NULL,
  description VARCHAR(255) NOT NULL,
  contenu TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- lu = 1 quand l'étudiant a terminé la lecture ; score = résultat du quiz
CREATE TABLE IF NOT EXISTS inscriptions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  course_id INT NOT NULL,
  lu TINYINT(1) NOT NULL DEFAULT 0,
  score INT NULL,
  total INT NULL,
  UNIQUE KEY unique_insc (user_id, course_id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS questions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  course_id INT NOT NULL,
  question VARCHAR(255) NOT NULL,
  option_a VARCHAR(150) NOT NULL,
  option_b VARCHAR(150) NOT NULL,
  option_c VARCHAR(150) NOT NULL,
  bonne_reponse CHAR(1) NOT NULL,
  FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

-- Compte administrateur : admin@elearning.mg / admin123
INSERT INTO users (nom, email, mot_de_passe, role) VALUES
('Administrateur', 'admin@elearning.mg', '$2b$10$y8.G7fpARlUdORUqO1eaKOo9WH9VJzSDs2ApYxBhKdmynUr/uLeRy', 'admin');

-- Un cours d'exemple avec 2 questions
INSERT INTO courses (titre, description, contenu) VALUES
('Introduction au HTML', 'Les bases du langage HTML.',
 'HTML est le langage qui décrit la structure d''une page web.\n\nUne page contient des balises : <h1> pour un titre, <p> pour un paragraphe, <a> pour un lien.\n\nUn fichier HTML a l''extension .html et s''ouvre dans un navigateur.');
INSERT INTO questions (course_id, question, option_a, option_b, option_c, bonne_reponse) VALUES
(1, 'Quelle balise sert à créer un paragraphe ?', '<p>', '<h1>', '<a>', 'A'),
(1, 'Quelle est l''extension d''un fichier HTML ?', '.php', '.html', '.exe', 'B');
