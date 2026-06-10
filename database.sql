-- =============================================
-- Online Voting System for Student Union
-- Database Setup
-- =============================================

CREATE DATABASE IF NOT EXISTS voting_system;
USE voting_system;

-- Students Table
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(20) UNIQUE NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    has_voted TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Positions Table (e.g. President, Vice President)
CREATE TABLE positions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description TEXT,
    display_order INT DEFAULT 0
);

-- Candidates Table
CREATE TABLE candidates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    position_id INT NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    photo VARCHAR(255) DEFAULT 'default.png',
    manifesto TEXT,
    FOREIGN KEY (position_id) REFERENCES positions(id) ON DELETE CASCADE
);

-- Votes Table
CREATE TABLE votes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    candidate_id INT NOT NULL,
    position_id INT NOT NULL,
    voted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id),
    FOREIGN KEY (candidate_id) REFERENCES candidates(id),
    FOREIGN KEY (position_id) REFERENCES positions(id)
);

-- Election Settings Table
CREATE TABLE settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(50) UNIQUE NOT NULL,
    setting_value VARCHAR(255)
);

-- Admin Table
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- =============================================
-- Sample Data
-- =============================================

INSERT INTO settings (setting_key, setting_value) VALUES
('election_name', 'Student Union Election 2025'),
('voting_open', '1'),
('election_date', '2025-06-15');

INSERT INTO admins (username, password) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'); -- password: password

INSERT INTO positions (title, description, display_order) VALUES
('President', 'Head of the Student Union', 1),
('Vice President', 'Assistant to the President', 2),
('Secretary General', 'Handles all student union records', 3),
('Treasurer', 'Manages student union finances', 4);

INSERT INTO candidates (position_id, full_name, manifesto) VALUES
(1, 'Ahmed Hassan Ali', 'Waxaan ku dadaali doonaa horumarinta xaaladda ardayda oo dhan.'),
(1, 'Fatima Omar Yusuf', 'Awood iyo horumar ayaan keenayaa ardayda.'),
(2, 'Mohamed Abdi Warsame', 'Garab adag oo madaxweynaha ku jira.'),
(2, 'Asad Ibrahim Farah', 'Midnimada ardayda ayaan u shaqayn doonaa.'),
(3, 'Hodan Nur Ahmed', 'Diiwaangelinta saxan iyo hufan.'),
(3, 'Abdullahi Yare Osman', 'Xogta ardayda si fiican u maamaali doonaa.'),
(4, 'Sahra Mohamud Said', 'Lacagta ardayda si daacad ah u maamaali doonaa.'),
(4, 'Dahir Abshir Egal', 'Miisaaniyad cad iyo hufan.'); 

-- Sample student (password: student123)
-- FIICHE: Student ID hadda waa numbers kaliya (tusaale: 2025001), sida shuruudda cusub ee login/register/forgot-password
INSERT INTO students (student_id, full_name, email, password) VALUES
('2025001', 'Test Student', 'test@university.edu', '$2y$10$TKh8H1.PyfcAT428C/W.zO3vGChZMnLwPkJXEHlXCIgbmREsV.G6y');
