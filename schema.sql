CREATE TABLE studyhub_courses (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  description VARCHAR(500) NULL,
  level VARCHAR(20) NOT NULL,
  weeks INT NOT NULL,
  tag VARCHAR(50) NULL,
  link VARCHAR(255) NULL,
  image VARCHAR(255) NULL
) CHARACTER SET utf8mb4;

INSERT INTO studyhub_courses (title, description, level, weeks, tag, link) VALUES
('Full Stack Web Development', 'Semantic HTML5, CSS layouts, PHP, MySQL and web security.', 'Beginner', 6, '5CS045', 'https://www.w3schools.com/html/'),
('Relational Databases & SQL', 'Normalization, ER diagrams, joins and prepared statements.', 'Intermediate', 5, 'Database', 'https://www.w3schools.com/sql/'),
('Server-Side PHP', 'Dynamic pages, form handling and sessions.', 'Beginner', 4, 'Backend', 'https://www.php.net/manual/en/'),
('Git & Server Deployment', 'Git branches and deployment with SSH and SCP.', 'Advanced', 4, 'Workflow', 'https://docs.github.com/en'),
('HTML5 Basics', 'A short introduction to HTML5 Basics.', 'Beginner', 2, 'Basics', ''),
('CSS Flexbox', 'A short introduction to CSS Flexbox.', 'Beginner', 2, 'Basics', ''),
('CSS Grid', 'A short introduction to CSS Grid.', 'Beginner', 2, 'Basics', ''),
('Responsive Design', 'A short introduction to Responsive Design.', 'Beginner', 2, 'Basics', ''),
('JavaScript Basics', 'A short introduction to JavaScript Basics.', 'Beginner', 2, 'Basics', ''),
('PHP Arrays', 'A short introduction to PHP Arrays.', 'Beginner', 2, 'Basics', ''),
('PHP Functions', 'A short introduction to PHP Functions.', 'Beginner', 2, 'Basics', ''),
('SQL Queries', 'A short introduction to SQL Queries.', 'Beginner', 2, 'Basics', ''),
('Web Forms', 'A short introduction to Web Forms.', 'Beginner', 2, 'Basics', ''),
('PDO and CRUD', 'Create, read, update and delete with PDO.', 'Intermediate', 3, 'Backend', ''),
('Web Security', 'Validation, escaping and safe uploads.', 'Advanced', 3, 'Security', '');
