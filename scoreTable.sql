CREATE TABLE students_scores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    namex VARCHAR(100) NOT NULL,
    englishx INT NOT NULL,
    mathx INT NOT NULL,
    chemistryx INT NOT NULL,
    totalx INT DEFAULT 0,
    positionx INT DEFAULT NULL
);

INSERT INTO students_scores (namex, englishx, mathx, chemistryx)
VALUES
('Alice', 80, 90, 85),
('Bob', 70, 95, 85),
('Charlie', 85, 85, 80),
('David', 80, 90, 85),
('Eve', 75, 80, 90);
