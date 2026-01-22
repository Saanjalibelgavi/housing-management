-- =====================================
-- RESET
-- =====================================
DROP DATABASE IF EXISTS housing_society;
CREATE DATABASE housing_society;
USE housing_society;

-- =====================================
-- TABLES
-- =====================================

CREATE TABLE flats (
    id INT AUTO_INCREMENT PRIMARY KEY,
    flat_no VARCHAR(10),
    parking_spot VARCHAR(10),
    water_meter INT,
    electricity_meter INT
);

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    password VARCHAR(255),
    role ENUM('admin','operator','user'),
    flat_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE owners (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    phone VARCHAR(15),
    photo VARCHAR(255),
    flat_id INT
);

CREATE TABLE bills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    flat_id INT,
    maintenance INT,
    parking INT,
    cultural INT,
    emergency INT,
    extra_services INT,
    total INT,
    bill_month VARCHAR(20),
    status ENUM('paid','unpaid') DEFAULT 'unpaid'
);

CREATE TABLE complaints (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    complaint TEXT,
    status ENUM('open','resolved') DEFAULT 'open'
);

CREATE TABLE visitors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    flat_id INT,
    visit_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE notices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100),
    message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================
-- FLATS (100)
-- =====================================
INSERT INTO flats (flat_no, parking_spot, water_meter, electricity_meter)
SELECT 
    CONCAT('A-', n),
    CONCAT('P-', n),
    100 + n,
    200 + n
FROM (
    SELECT @n:=@n+1 n FROM information_schema.tables, (SELECT @n:=0) t LIMIT 100
) nums;

-- =====================================
-- USERS
-- password: admin123
-- =====================================
INSERT INTO users VALUES
(NULL,'Admin','admin@society.com',
'$2y$10$yH6KkF2Z8d7L9O6J6yWvseQk9Fh7M0R8Vx5s5mQyqgX5K0YF0uJcG','admin',NULL,NOW()),
(NULL,'Operator','operator@society.com',
'$2y$10$yH6KkF2Z8d7L9O6J6yWvseQk9Fh7M0R8Vx5s5mQyqgX5K0YF0uJcG','operator',NULL,NOW());

INSERT INTO users (name,email,password,role,flat_id)
SELECT 
    CONCAT('Resident ', id),
    CONCAT('resident',id,'@society.com'),
    '$2y$10$yH6KkF2Z8d7L9O6J6yWvseQk9Fh7M0R8Vx5s5mQyqgX5K0YF0uJcG',
    'user',
    id
FROM flats;

-- =====================================
-- OWNERS
-- =====================================
INSERT INTO owners (name, phone, photo, flat_id)
SELECT 
    CONCAT('Owner ', id),
    CONCAT('98', LPAD(id,8,'0')),
    'default.png',
    id
FROM flats;

-- =====================================
-- BILLS (REALISTIC VARIATION)
-- =====================================
INSERT INTO bills
(flat_id,maintenance,parking,cultural,emergency,extra_services,total,bill_month,status)
SELECT
    id,
    1400 + (id % 200),
    300,
    150,
    100,
    (id % 3) * 200,
    1950 + (id % 200) + ((id % 3) * 200),
    ELT((id % 4)+1,'Jan-2026','Feb-2026','Mar-2026','Apr-2026'),
    IF(id % 2 = 0,'paid','unpaid')
FROM flats;

-- =====================================
-- COMPLAINTS (REALISTIC)
-- =====================================
INSERT INTO complaints (user_id, complaint, status)
SELECT
    id,
    ELT((id % 5)+1,
        'Water leakage in bathroom',
        'Lift not working',
        'Power backup issue',
        'Parking dispute',
        'Noise complaint'
    ),
    IF(id % 2 = 0,'resolved','open')
FROM users
WHERE role='user';

-- =====================================
-- VISITORS
-- =====================================
INSERT INTO visitors (name, flat_id)
SELECT 
    CONCAT('Visitor ', id),
    id
FROM flats;

-- =====================================
-- NOTICES
-- =====================================
INSERT INTO notices (title, message)
SELECT
    CONCAT('Society Notice ', id),
    CONCAT('Important notice regarding society matter #', id)
FROM flats;
