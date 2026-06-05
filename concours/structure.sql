CREATE DATABASE structure DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE question (
     nbr_question INT AUTO_INCREMENT,
     question VARCHAR(100),
     points INT,
     reponse BOOLEAN,
     PRIMARY KEY(nbr_question)
     ) ENGINE InnoDB;



     INSERT INTO question (question, points, reponse) VALUES
     ("Le ciel est bleu ?", 10, TRUE),
     ("La terre est ronde ?", 100, TRUE),
     ("Le feu ça mouille ?", 80, FALSE),
     ("Le Soleil est un rectangle ?", 20, FALSE),
     ("Les cours de M Lefèvre sont bien ?", 25, TRUE),
     ("Le sport de haut niveau est simple ?", 80, FALSE),
     ("CR7 est meilleur que Messi ?", 10, TRUE),
     ("Le papier est plus solide que le béton ?", 60, FALSE),
     ("Les chaises permettent de s'assoir ?", 30, TRUE),
     ("1 euros c'est beaucoup d'argent ?", 15, FALSE);

CREATE USER panini@localhost IDENTIFIED BY 'youpi';

GRANT ALL ON structure.* TO panini@localhost
SHOW GRANTS FOR panini@localhost;

CREATE TABLE joueur (
    pseudo VARCHAR(50) PRIMARY KEY, 
    code CHAR(6) NOT NULL           
);

INSERT INTO joueur (pseudo, code) VALUES
('MATHIEU', 'A1B2C3'),
('HUGO', 'X9Y8Z7'),
('BAPTISTE', 'L5M6N7'),
('HAMZA', 'Q1W2E3'),
('AMINE', 'R4T5Y6');