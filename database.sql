-- ============================================
-- CrackBharti - Database Setup
-- ============================================

CREATE DATABASE IF NOT EXISTS crackbharti CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE crackbharti;

-- Users table
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) UNIQUE,
  phone VARCHAR(15),
  password VARCHAR(255),
  total_score INT DEFAULT 0,
  tests_taken INT DEFAULT 0,
  streak_days INT DEFAULT 0,
  last_login DATE,
  is_active TINYINT(1) DEFAULT 0,
  is_dummy TINYINT(1) DEFAULT 0,
  expiry_date DATE DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Questions table
CREATE TABLE IF NOT EXISTS questions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  question TEXT NOT NULL,
  options JSON NOT NULL,
  correct_answer VARCHAR(1) NOT NULL,
  explanation TEXT,
  topic VARCHAR(100),
  difficulty ENUM('easy','medium','hard') DEFAULT 'medium',
  source VARCHAR(50) DEFAULT 'manual',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Test attempts table
CREATE TABLE IF NOT EXISTS test_attempts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  score INT DEFAULT 0,
  total_questions INT DEFAULT 0,
  time_taken INT DEFAULT 0,
  topic VARCHAR(100),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Test answers table
CREATE TABLE IF NOT EXISTS test_answers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  attempt_id INT NOT NULL,
  question_id INT NOT NULL,
  user_answer VARCHAR(1),
  is_correct TINYINT(1) DEFAULT 0,
  FOREIGN KEY (attempt_id) REFERENCES test_attempts(id),
  FOREIGN KEY (question_id) REFERENCES questions(id)
);

-- Payments table (manual UPI)
CREATE TABLE IF NOT EXISTS payments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  amount DECIMAL(10,2),
  utr_number VARCHAR(50),
  status ENUM('pending','approved','rejected') DEFAULT 'pending',
  plan_months INT DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id)
);

-- ============================================
-- SEED DATA: Dummy leaderboard users
-- ============================================
INSERT INTO users (name, email, total_score, tests_taken, is_active, is_dummy, expiry_date) VALUES
('Rohit Patel', 'rohit_dummy@x.com', 847, 23, 1, 1, '2099-12-31'),
('Priya Shah', 'priya_dummy@x.com', 821, 19, 1, 1, '2099-12-31'),
('Mahesh Solanki', 'mahesh_dummy@x.com', 798, 17, 1, 1, '2099-12-31'),
('Kavya Desai', 'kavya_dummy@x.com', 776, 15, 1, 1, '2099-12-31'),
('Jignesh Rathod', 'jignesh_dummy@x.com', 754, 14, 1, 1, '2099-12-31'),
('Nisha Joshi', 'nisha_dummy@x.com', 731, 12, 1, 1, '2099-12-31'),
('Deepak Parmar', 'deepak_dummy@x.com', 712, 11, 1, 1, '2099-12-31'),
('Rekha Bhatt', 'rekha_dummy@x.com', 689, 10, 1, 1, '2099-12-31');

-- ============================================
-- SEED DATA: Sample questions (Gujarat Exam)
-- ============================================
INSERT INTO questions (question, options, correct_answer, explanation, topic, difficulty, source) VALUES
('Gujarat nu sthapana divas kayo chhe?', '["A) 1 January", "B) 1 May", "C) 15 August", "D) 26 January"]', 'B', 'Gujarat 1 May 1960 na roj Bombay State mathi alag thai ne banyun.', 'Gujarat History', 'easy', 'manual'),
('GPSC no full form shu chhe?', '["A) Gujarat Public Service Commission", "B) Government Public Selection Committee", "C) Gujarat Police Selection Commission", "D) General Public Service Council"]', 'A', 'GPSC = Gujarat Public Service Commission — Gujarat ma government jobs mate exam leta.', 'General', 'easy', 'manual'),
('Gujarat ni rajdhani koi chhe?', '["A) Surat", "B) Ahmedabad", "C) Gandhinagar", "D) Vadodara"]', 'C', 'Gandhinagar 1970 ma Gujarat ni nayi rajdhani bani, Ahmedabad pachhi.', 'Gujarat Geography', 'easy', 'manual'),
('India nu bandharan kyare laagu padyu?', '["A) 15 August 1947", "B) 26 January 1950", "C) 26 November 1949", "D) 1 January 1950"]', 'B', 'Indian Constitution 26 November 1949 ma pass thayo pan 26 January 1950 ma laagu padyo.', 'Indian Constitution', 'easy', 'manual'),
('Gujarat na mukhyamantri kon chhe (2024)?', '["A) Vijay Rupani", "B) Nitin Patel", "C) Bhupendrabhai Patel", "D) Anandiben Patel"]', 'C', 'Bhupendrabhai Patel September 2021 thi Gujarat na mukhyamantri chhe.', 'Current Affairs', 'easy', 'manual'),
('India ni sauthee lambi nadi koi chhe?', '["A) Ganga", "B) Godavari", "C) Yamuna", "D) Brahmaputra"]', 'A', 'Ganga 2,525 km lambi India ni sauthee lambi nadi chhe.', 'Geography', 'medium', 'manual'),
('Panchayati Raj nu provision India na Constitution na kaya Article ma chhe?', '["A) Article 40", "B) Article 32", "C) Article 51", "D) Article 356"]', 'A', 'Article 40 state governments ne Panchayati Raj institutions banava ma help kare chhe.', 'Indian Constitution', 'medium', 'manual'),
('Gujarat ma kula jilla ketla chhe?', '["A) 25", "B) 30", "C) 33", "D) 36"]', 'C', 'Gujarat ma harahar 33 jilla chhe (2013 thi).', 'Gujarat Geography', 'easy', 'manual'),
('Sardar Vallabhbhai Patel nu janmasthan koi chhe?', '["A) Ahmedabad", "B) Nadiad", "C) Karamsad", "D) Anand"]', 'C', 'Sardar Patel nu janm 31 October 1875 ma Karamsad, Gujarat ma thayun hatu.', 'Gujarat History', 'easy', 'manual'),
('India na President nu term kita varsh nu hoy chhe?', '["A) 4 years", "B) 5 years", "C) 6 years", "D) 3 years"]', 'B', 'Indian President 5 varsh mate chunai ne aave chhe — Article 56 anusaar.', 'Indian Constitution', 'easy', 'manual');

-- Admin user (password: admin123)
INSERT INTO users (name, email, password, is_active, is_dummy) VALUES
('Admin', 'admin@crackbharti.in', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, 0);
