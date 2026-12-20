-- Study With Me: run this once in phpMyAdmin (select your database first).

CREATE TABLE IF NOT EXISTS Levels (
  level_id   INT AUTO_INCREMENT PRIMARY KEY,
  level_name VARCHAR(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS Courses (
  course_id   INT AUTO_INCREMENT PRIMARY KEY,
  title       VARCHAR(200) NOT NULL,
  description TEXT DEFAULT NULL,
  image       VARCHAR(250) DEFAULT NULL,
  duration    INT DEFAULT NULL,
  level_id    INT NOT NULL,
  CONSTRAINT fk_courses_level FOREIGN KEY (level_id) REFERENCES Levels (level_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO Levels (level_id, level_name) VALUES
  (1, 'Beginner'), (2, 'Intermediate'), (3, 'Advanced')
ON DUPLICATE KEY UPDATE level_name = VALUES(level_name);

-- Starter courses (the ones from Workshop 2). Images for these live in /images.
INSERT INTO Courses (title, description, image, duration, level_id) VALUES
  ('HTML & CSS Basics', 'Learn to build and style web pages from scratch.', 'images/4.png', 6, 1),
  ('JavaScript Intro',  'Make your pages interactive with core JS concepts.', 'images/5.png', 8, 2),
  ('Databases',         'Understand tables, queries, and relationships.',     'images/6.png', 5, 1);
