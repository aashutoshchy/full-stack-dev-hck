CREATE TABLE courses (
  CourseID INT AUTO_INCREMENT PRIMARY KEY,
  CourseTitle VARCHAR(150) NOT NULL,
  CourseDescription VARCHAR(500) NOT NULL,
  CourseLevel VARCHAR(20) NOT NULL,
  CourseWeeks INT NOT NULL,
  CourseImage VARCHAR(255) NULL
) DEFAULT CHARSET=utf8mb4;

INSERT INTO courses (CourseTitle, CourseDescription, CourseLevel, CourseWeeks) VALUES
('4CS019 Introduction to Object-Oriented Programming','Learn classes, objects, inheritance and polymorphism using Java.','Beginner',8),
('4CS020 Introduction to Databases','Design tables, write SQL queries and understand data relationships.','Intermediate',6),
('4CS021 Web Development Basics','Build web pages with HTML, CSS and PHP from scratch.','Beginner',4),
('4CS022 Data Structures and Algorithms','Understand lists, trees, sorting and searching techniques.','Advanced',10);
