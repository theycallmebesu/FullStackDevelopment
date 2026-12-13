-- =====================================================
-- Week 3 Workshop: Student Learning Resource Platform
-- Database: np03cy4a250116
-- =====================================================

-- =====================================================
-- 1. CREATE TABLE QUERIES
-- (parent tables first, then tables with foreign keys)
-- =====================================================

CREATE TABLE CourseLevels (
    LevelID INT AUTO_INCREMENT PRIMARY KEY,
    LevelName VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE Courses (
    CourseID INT AUTO_INCREMENT PRIMARY KEY,
    CourseTitle VARCHAR(100) NOT NULL,
    LevelID INT NOT NULL,
    DurationWeeks INT NOT NULL,
    FOREIGN KEY (LevelID) REFERENCES CourseLevels(LevelID)
);

CREATE TABLE Resources (
    ResourceID INT AUTO_INCREMENT PRIMARY KEY,
    CourseID INT NOT NULL,
    ResourceTitle VARCHAR(150) NOT NULL,
    ResourceType VARCHAR(50) NOT NULL,
    ResourceURL VARCHAR(255) DEFAULT NULL,
    FOREIGN KEY (CourseID) REFERENCES Courses(CourseID)
);

CREATE TABLE Customer (
    CustomerID VARCHAR(10) PRIMARY KEY,
    FirstName VARCHAR(50) NOT NULL,
    LastName VARCHAR(50) NOT NULL,
    CustomerCity VARCHAR(50) NOT NULL
);

CREATE TABLE CustomerPhone (
    Phone VARCHAR(15) PRIMARY KEY,
    CustomerID VARCHAR(10) NOT NULL,
    FOREIGN KEY (CustomerID) REFERENCES Customer(CustomerID)
);

CREATE TABLE Product (
    ProductID VARCHAR(10) PRIMARY KEY,
    ProductName VARCHAR(100) NOT NULL,
    Price DECIMAL(10,2) NOT NULL
);

CREATE TABLE Orders (
    OrderID INT PRIMARY KEY,
    CustomerID VARCHAR(10) NOT NULL,
    ProductID VARCHAR(10) NOT NULL,
    FOREIGN KEY (CustomerID) REFERENCES Customer(CustomerID),
    FOREIGN KEY (ProductID) REFERENCES Product(ProductID)
);

-- =====================================================
-- 2. INSERT INTO QUERIES
-- =====================================================

INSERT INTO CourseLevels (LevelID, LevelName) VALUES
(1, 'Beginner'),
(2, 'Advanced');

INSERT INTO Courses (CourseID, CourseTitle, LevelID, DurationWeeks) VALUES
(1, 'PHP Basics', 1, 6),
(2, 'Advanced PHP', 2, 8),
(3, 'Java Programming', 1, 4),
(4, 'HTML & CSS', 1, 4),
(5, 'Python Basics', 2, 2);

INSERT INTO Resources (ResourceID, CourseID, ResourceTitle, ResourceType, ResourceURL) VALUES
(1, 1, 'PHP Introduction', 'PDF', 'https://example.com/php-intro'),
(2, 1, 'PHP Variables Tutorial', 'Video', 'https://example.com/php-variables'),
(3, 2, 'Advanced PHP Functions', 'PDF', 'https://example.com/php-functions'),
(4, 4, 'HTML Introduction', 'Video', 'https://example.com/html-intro'),
(5, 5, 'Python Basics Notes', 'PDF', 'https://example.com/python-notes');

INSERT INTO Customer (CustomerID, FirstName, LastName, CustomerCity) VALUES
('C1', 'Sunita', 'Rai', 'Kathmandu'),
('C2', 'Rai', 'Thapa', 'Pokhara');

INSERT INTO CustomerPhone (Phone, CustomerID) VALUES
('9818334117', 'C1');

-- =====================================================
-- 3. SELECT QUERY
-- =====================================================

SELECT * FROM Courses;

-- =====================================================
-- 4. INNER JOIN
-- Only courses that have resources
-- =====================================================

SELECT c.CourseTitle, r.ResourceTitle, r.ResourceType
FROM Courses c
INNER JOIN Resources r ON c.CourseID = r.CourseID;

-- =====================================================
-- 5. LEFT JOIN
-- All courses; Java Programming shows NULL (no resources)
-- =====================================================

SELECT c.CourseTitle, r.ResourceTitle
FROM Courses c
LEFT JOIN Resources r ON c.CourseID = r.CourseID;

-- =====================================================
-- 6. CREATE VIEW
-- =====================================================

CREATE VIEW CourseResourceView AS
SELECT Courses.CourseTitle,
       Resources.ResourceTitle,
       Resources.ResourceType
FROM Courses
JOIN Resources ON Courses.CourseID = Resources.CourseID;

-- Test the view
SELECT * FROM CourseResourceView;

-- =====================================================
-- 7. GROUP BY with COUNT
-- Number of resources for each course
-- =====================================================

SELECT c.CourseTitle, COUNT(r.ResourceID) AS TotalResources
FROM Courses c
LEFT JOIN Resources r ON c.CourseID = r.CourseID
GROUP BY c.CourseID, c.CourseTitle;

-- =====================================================
-- 8. CTE (Common Table Expression)
-- Courses that have at least one resource
-- =====================================================

WITH ResourceCounts AS (
    SELECT CourseID, COUNT(*) AS TotalResources
    FROM Resources
    GROUP BY CourseID
)
SELECT Courses.CourseTitle,
       COALESCE(ResourceCounts.TotalResources, 0) AS TotalResources
FROM Courses
LEFT JOIN ResourceCounts
ON Courses.CourseID = ResourceCounts.CourseID
WHERE COALESCE(ResourceCounts.TotalResources, 0) >= 1;